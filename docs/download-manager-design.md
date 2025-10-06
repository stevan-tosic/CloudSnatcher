## DownloadManager (main flow)

1. Receive an input URL string.
2. For each registered provider in order:  
   2.1. Ask the provider if it supports the URL.  
   2.2. If supported, delegate the download to that provider and stop iterating.
3. If no provider supports the URL, raise an “unsupported URL” error.
4. Return the downloaded file as an UploadedFile.
5. Halt.

## Provider contract (what every provider does)

1. ```supports```: inspect the URL and decide if this provider can handle it.
2. ```download```:  
   2.1. Normalize the URL (clean up, extract IDs, resolve short links).  
   2.2. Build or resolve a direct download endpoint.  
   2.3. Perform an HTTP GET with streaming and follow redirects.  
   2.4. Validate response status and content length.  
   2.5. Stream bytes to a temporary file on disk.  
   2.6. Derive filename (from Content-Disposition or URL path).  
   2.7. Detect MIME type (header first, fallback heuristics).  
   2.8. Wrap the temp file into an UploadedFile and return it.  
   2.9. On failure, raise a domain download error.

### HTTP/HTTPS Provider (direct URLs)

1. Check that the scheme is http or https.
2. Follow redirects until final URL is reached.
3. Validate status code and content headers.
4. Stream to temp file and return as UploadedFile.
5. On non-200 or I/O failure, raise a provider failure error.

### Google Drive Provider

1. Detect Drive host and known URL shapes.
2. Extract the file ID from the URL.
3. Resolve to a download/export endpoint using the file ID.
4. Handle confirmation or consent steps if required for large files.
5. Stream to temp file, infer filename and MIME, return UploadedFile.
6. On missing ID, forbidden access, or invalid response, raise a provider failure error.

### OneDrive Provider

1. Detect OneDrive/Share URL patterns.
2. Resolve the share link to a direct download link.
3. Validate response and stream to temp file.
4. Infer filename and MIME, return UploadedFile.
5. On resolution or HTTP failure, raise a provider failure error.

## Error handling (domain-level)

1. For unsupported URLs, raise UnsupportedUrlException.
2. For network, HTTP, or parsing failures, raise ProviderFailureException.
3. For generic issues, raise DownloadException.
4. Ensure all exceptions carry a clear, actionable message.

## Extensibility (adding a new provider)

1. Create a new provider class implementing the shared provider contract.
2. Implement supports to recognize the provider’s URL patterns.
3. Implement download to resolve and stream the file reliably.
4. Register the provider with the DownloadManager (constructor or runtime add).
5. Add contract tests for supports, success path, and failure cases.
6. No changes to existing providers or manager are required.

## Helpers (shared utilities)

1. Put URL parsing and normalization in a small helper utility.
2. Keep helpers stateless and covered by unit tests.
3. Avoid global functions; keep everything namespaced and discoverable.