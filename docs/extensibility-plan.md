## Plan for Extensibility

- Create a new provider class implementing the shared provider contract
- Implement the `supports` method to recognize URL patterns specific to the provider
- Implement the `download` method with provider-specific logic to handle the download process
- Register the provider in the dependency injection container and add the `coding_task.downloader.provider` tag
- Ensure the `Downloader` receives all providers via the tagged iterator argument
- Add appropriate tests to verify the provider's functionality
