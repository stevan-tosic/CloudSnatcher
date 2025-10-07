## DownloadManager (main flow)

1. Accept an input URL string.
2. Iterate through each registered provider in sequence:  
   2.1. Query the provider to determine if it supports the URL.  
   2.2. If supported, delegate the download to that provider and exit the loop.
3. If no provider supports the URL, throw an `UnsupportedUrlException`.
4. On successful download, return the file as an `UploadedFile`.
5. End process.

## Provider contract (what every provider does)

1. `supports`: Examine the URL to determine if this provider can handle it.
2. `download`:  
   2.1. Normalize the URL (clean up, extract IDs, resolve short links).  
   2.2. Construct or resolve a direct download endpoint.  
   2.3. Execute an HTTP GET request with streaming, following redirects as needed.  
   2.4. Validate the response status and content length.  
   2.5. Stream the file bytes to a temporary location on disk.  
   2.6. Determine the filename (using Content-Disposition header or URL path).  
   2.7. Detect the MIME type (prefer header, fallback to heuristics).  
   2.8. Wrap the temporary file as an UploadedFile and return it.  
   2.9. On any failure, throw a domain-specific download error.

### HTTP/HTTPS Provider (direct URLs)

1. Ensure the URL scheme is either `http` or `https`.
2. Automatically follow redirects until the final destination URL is reached.
3. Confirm the response has a successful status code and valid content headers.
4. Stream the file to a temporary location and wrap it as an `UploadedFile`.
5. If the response is not successful or an I/O error occurs, throw a provider failure exception.

### Google Drive Provider

1. Identify Google Drive host and recognize supported URL formats.
2. Parse and validate the file ID from the provided URL.
3. Construct the appropriate download or export endpoint using the file ID.
4. Manage confirmation or consent flows for large or restricted files.
5. Stream the file to a temporary location, determine filename and MIME type, and return as UploadedFile.
6. If the file ID is missing, access is denied, or the response is invalid, throw a provider failure exception.

### OneDrive Provider

1. Detect and parse OneDrive or Share URL patterns to identify supported links.
2. Resolve the share link to obtain a direct download endpoint, handling any required API calls or redirects.
3. Validate the HTTP response, ensuring a successful status and expected content headers, then stream the file to a temporary location.
4. Extract the filename and MIME type from headers or URL, and wrap the file as an UploadedFile.
5. If link resolution fails or an HTTP error occurs, throw a provider-specific failure exception with a clear message.

## Error handling (domain-level)

1. If a URL is not supported, throw an `UnsupportedUrlException` with a message indicating the unsupported format.
2. For network, HTTP, or parsing errors, throw a `ProviderFailureException` detailing the specific failure encountered.
3. For any other unexpected issues, throw a `DownloadException` with a clear, actionable description.
4. Ensure all exceptions include concise, user-friendly messages to aid troubleshooting.

## Extensibility (adding a new provider)

1. Create a new provider class that implements the shared provider contract.
2. Implement the `supports` method to accurately detect the provider’s URL patterns.
3. Implement the `download` method to reliably resolve and stream files.
4. Register the provider with the `DownloadManager` via constructor or at runtime.
5. Add contract tests covering `supports`, successful downloads, and failure scenarios.
6. No changes to existing providers or the manager are required.
