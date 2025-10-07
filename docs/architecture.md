## Core Components:

- Central `Downloader` class orchestrates the download process
- `HandlerInterface` contract that all provider handlers implement
- Concrete provider implementations for different services, registered dynamically
- Domain-specific error handling via custom exceptions

## Design Patterns:

- Strategy Pattern: Providers implement the same `HandlerInterface` contract
- Chain of Responsibility: `Downloader` iterates providers to find one supporting the URL
- Interface-based Design: Common contract for all providers
- Delegation: `Downloader` delegates download and transformation to appropriate provider and transformer
- Open/Closed Principle: System is open for extension (new providers) without modifying existing code

## Code Organization:

- Clear separation of concerns between downloader, providers, and transformer
- Modular approach with specialized provider handlers
- Well-defined extension points for adding new providers
- Shared utilities as stateless helpers
