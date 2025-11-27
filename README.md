# SOA Analysis: ShopSimply E-Commerce System

## Task 1 – Domain Decomposition

Breaking down ShopSimply into major business processes:

### Major Domains:
1. **Product Catalog Management** - Product browsing, searching, filtering, and categorization
2. **Shopping Cart Management** - Add/remove items, quantity updates, cart persistence
3. **Order Processing** - Checkout, payment processing, order creation
4. **Order History & Tracking** - View past orders, order status tracking
5. **User Management** - Authentication, authorization, user profiles
6. **Inventory Management** - Product stock tracking, availability checking
7. **Analytics & Reporting** - Sales trends, product views, best sellers

---

## Task 2 – Identify Service Candidates

Based on SOA characteristics (interface contract, interoperability, discoverability):

### 1. Product Catalog Service
- **Interface Contract**: REST API endpoints for product CRUD operations
- **Interoperability**: JSON responses consumable by web, mobile, third-party apps
- **Discoverability**: `/api/products.php` - GET with pagination, search, filter, sort
- **Operations**: 
  - `getProducts(page, search, category, sort)`
  - `getProductById(id)`
  - `updateProductViews(id)`

### 2. Shopping Cart Service
- **Interface Contract**: REST API for cart operations
- **Interoperability**: Stateless JSON API, supports guest and authenticated users
- **Discoverability**: `/api/cart.php` - POST for add, GET for retrieve
- **Operations**:
  - `addToCart(user_id, product_id, quantity)`
  - `getCartItems(user_id)`
  - `removeFromCart(cart_id)`
  - `updateQuantity(cart_id, quantity)`

### 3. Order Management Service
- **Interface Contract**: REST API for order processing
- **Interoperability**: JSON-based order data exchange
- **Discoverability**: `/api/orders.php` - POST for creation
- **Operations**:
  - `createOrder(user_id, cart_items)`
  - `getOrderById(order_id)`
  - `updateOrderStatus(order_id, status)`

### 4. Order History Service
- **Interface Contract**: REST API for historical order retrieval
- **Interoperability**: JSON with nested order items structure
- **Discoverability**: `/api/my-orders.php` - GET orders by user
- **Operations**:
  - `getOrderHistory(user_id)`
  - `getOrderDetails(order_id)`

### 5. Payment Processing Service
- **Interface Contract**: REST API for payment transactions
- **Interoperability**: Integrates with external payment gateways (future)
- **Discoverability**: Currently embedded in checkout flow
- **Operations**:
  - `processPayment(order_id, payment_details)`
  - `validatePayment(transaction_id)`
  - `refundPayment(order_id)`

### 6. User Authentication Service
- **Interface Contract**: REST API for user management
- **Interoperability**: Token-based authentication (JWT implementation recommended)
- **Discoverability**: Future `/api/auth.php`
- **Operations**:
  - `login(username, password)`
  - `register(user_data)`
  - `validateToken(token)`
  - `logout(token)`

### 7. Analytics Service
- **Interface Contract**: REST API for business intelligence
- **Interoperability**: Returns aggregated data for dashboards
- **Discoverability**: Future `/api/analytics.php`
- **Operations**:
  - `getSalesTrends(date_range)`
  - `getBestSellers(limit)`
  - `getProductViews(product_id)`

---

## Task 3 – Apply the 7 Steps of SOA Approach

### Service 1: Product Catalog Service

#### 1. Domain Decomposition
- **Domain**: Product Management
- **Subdomain**: Catalog browsing, search, filtering
- **Business Function**: Enable customers to discover and view products

#### 2. Goal-Service Model Creation
- **Goal**: Provide fast, searchable product catalog
- **Service Model**: Stateless query service
- **SLA**: <500ms response time, 99.9% uptime

#### 3. Subsystem Analysis
- **Data Layer**: Products table (MySQL)
- **Business Logic**: Search algorithm, pagination, sorting
- **Presentation**: JSON API response
- **Dependencies**: Database connection service

#### 4. Service Allocation
- **Deployment**: Shared hosting environment
- **Resource Allocation**: Database connection pooling
- **Load Distribution**: Can be horizontally scaled with read replicas

#### 5. Component Specification
- **Input**: GET parameters (page, search, category, sort)
- **Output**: JSON {products[], pagination{}}
- **Error Handling**: HTTP status codes (200, 400, 500)
- **Security**: Input sanitization, SQL injection prevention

#### 6. Structuring Using Patterns
- **Pattern**: Repository Pattern (data access abstraction)
- **Pattern**: Pagination Pattern (large dataset handling)
- **Pattern**: Filter Pattern (dynamic query building)

#### 7. Technology Realization Mapping
- **Strategy**: BUILD (custom implementation)
- **Technology**: PHP 7.4+, MySQL, REST/JSON
- **Protocol**: HTTP/HTTPS
- **Data Format**: JSON

---

### Service 2: Shopping Cart Service

#### 1. Domain Decomposition
- **Domain**: Order Preparation
- **Subdomain**: Temporary storage, item management
- **Business Function**: Allow customers to accumulate items before purchase

#### 2. Goal-Service Model Creation
- **Goal**: Persistent cart across sessions
- **Service Model**: CRUD service with session management
- **SLA**: <200ms response, 100% data consistency

#### 3. Subsystem Analysis
- **Data Layer**: Cart table + LocalStorage (hybrid)
- **Business Logic**: Quantity updates, duplicate checking
- **Presentation**: JSON API + client-side persistence
- **Dependencies**: Product Service (validation), User Service

#### 4. Service Allocation
- **Deployment**: Co-located with main application
- **State Management**: Database + browser localStorage
- **Synchronization**: Async API calls

#### 5. Component Specification
- **Input**: POST {user_id, product_id, quantity}
- **Output**: JSON {message, cart_id}
- **Validation**: Product existence, quantity limits
- **Security**: User authentication, CSRF protection

#### 6. Structuring Using Patterns
- **Pattern**: Optimistic Locking (inventory)
- **Pattern**: Cache-Aside (localStorage + DB sync)
- **Pattern**: Command Pattern (cart operations)

#### 7. Technology Realization Mapping
- **Strategy**: BUILD (custom implementation)
- **Technology**: PHP + MySQL + JavaScript LocalStorage
- **Protocol**: REST over HTTPS
- **Data Format**: JSON

---

### Service 3: Order Management Service

#### 1. Domain Decomposition
- **Domain**: Order Fulfillment
- **Subdomain**: Order creation, status tracking
- **Business Function**: Convert cart to confirmed order

#### 2. Goal-Service Model Creation
- **Goal**: Reliable order processing with atomicity
- **Service Model**: Transactional service
- **SLA**: 100% order accuracy, <2s processing time

#### 3. Subsystem Analysis
- **Data Layer**: Orders + Order_Items tables
- **Business Logic**: Cart-to-order conversion, total calculation
- **Presentation**: JSON confirmation response
- **Dependencies**: Cart Service, Payment Service, Inventory Service

#### 4. Service Allocation
- **Deployment**: Main application server
- **Transaction Management**: Database transactions (ACID)
- **Concurrency**: Row-level locking

#### 5. Component Specification
- **Input**: POST {user_id, cart_items[]}
- **Output**: JSON {order_id, total_amount, status}
- **Transaction**: Multi-table insert (orders + order_items)
- **Rollback**: On payment failure or inventory shortage

#### 6. Structuring Using Patterns
- **Pattern**: Transaction Script (order processing flow)
- **Pattern**: Unit of Work (atomic multi-table operations)
- **Pattern**: Saga Pattern (distributed transaction alternative)

#### 7. Technology Realization Mapping
- **Strategy**: BUILD (core business logic)
- **Technology**: PHP + MySQL Transactions
- **Protocol**: REST/JSON
- **Future Integration**: Message Queue (RabbitMQ) for async processing

---

### Service 4: Payment Processing Service

#### 1. Domain Decomposition
- **Domain**: Financial Transactions
- **Subdomain**: Payment authorization, settlement
- **Business Function**: Secure payment processing

#### 2. Goal-Service Model Creation
- **Goal**: PCI-compliant payment processing
- **Service Model**: Integration service (gateway wrapper)
- **SLA**: <3s authorization, 99.99% reliability

#### 3. Subsystem Analysis
- **Data Layer**: Transaction logs (encrypted)
- **Business Logic**: Payment validation, fraud detection
- **Presentation**: Success/failure response
- **Dependencies**: External payment gateway (Stripe, PayPal)

#### 4. Service Allocation
- **Deployment**: Isolated payment processing service
- **Security Zone**: DMZ with strict firewall rules
- **Compliance**: PCI DSS requirements

#### 5. Component Specification
- **Input**: POST {order_id, card_details, amount}
- **Output**: JSON {transaction_id, status, message}
- **Encryption**: TLS 1.3, tokenization
- **Auditing**: Full transaction logging

#### 6. Structuring Using Patterns
- **Pattern**: Adapter Pattern (payment gateway abstraction)
- **Pattern**: Circuit Breaker (gateway failure handling)
- **Pattern**: Retry Pattern (transient failures)

#### 7. Technology Realization Mapping
- **Strategy**: INTEGRATE (wrap external gateway)
- **Technology**: Stripe API / PayPal SDK
- **Protocol**: HTTPS REST
- **Fallback**: Multiple gateway support

---

### Service 5: User Authentication Service

#### 1. Domain Decomposition
- **Domain**: Security & Access Control
- **Subdomain**: Identity verification, session management
- **Business Function**: Secure user access

#### 2. Goal-Service Model Creation
- **Goal**: Secure, scalable authentication
- **Service Model**: Stateless token-based auth
- **SLA**: <100ms token validation, 99.99% uptime

#### 3. Subsystem Analysis
- **Data Layer**: Users table (hashed passwords)
- **Business Logic**: Credential verification, JWT generation
- **Presentation**: Token-based API
- **Dependencies**: None (foundational service)

#### 4. Service Allocation
- **Deployment**: Centralized auth server
- **State Management**: Stateless JWT tokens
- **Session Storage**: Redis (optional)

#### 5. Component Specification
- **Input**: POST {username, password}
- **Output**: JSON {token, user_id, role, expires_at}
- **Token**: JWT with 24h expiration
- **Security**: bcrypt password hashing, HTTPS only

#### 6. Structuring Using Patterns
- **Pattern**: Token-Based Authentication
- **Pattern**: Role-Based Access Control (RBAC)
- **Pattern**: Singleton (auth instance)

#### 7. Technology Realization Mapping
- **Strategy**: BUILD with library (use Firebase JWT PHP)
- **Technology**: PHP + JWT library + bcrypt
- **Protocol**: HTTPS
- **Future**: OAuth 2.0 / OpenID Connect

---

## Task 4 – Simple SOA Diagram

```
┌─────────────────────────────────────────────────────────────────┐
│                         CONSUMERS                                 │
│  ┌──────────┐  ┌──────────┐  ┌──────────┐  ┌──────────┐        │
│  │  Web App │  │ Mobile   │  │  Admin   │  │ Partners │        │
│  │(Browser) │  │   App    │  │ Dashboard│  │   API    │        │
│  └────┬─────┘  └────┬─────┘  └────┬─────┘  └────┬─────┘        │
└───────┼─────────────┼─────────────┼─────────────┼───────────────┘
        │             │             │             │
        └─────────────┴─────────────┴─────────────┘
                         │
        ╔════════════════▼════════════════════════════════╗
        ║      ENTERPRISE SERVICE BUS (ESB)               ║
        ║  ┌──────────────────────────────────────────┐  ║
        ║  │  Message Routing & Transformation        │  ║
        ║  │  Protocol Translation (HTTP/SOAP/REST)   │  ║
        ║  │  Service Registry & Discovery            │  ║
        ║  │  Security Gateway (Authentication)       │  ║
        ║  │  Logging & Monitoring                    │  ║
        ║  └──────────────────────────────────────────┘  ║
        ╚════════════════╤════════════════════════════════╝
                         │
        ┌────────────────┴────────────────┐
        │                                 │
┌───────▼────────┐              ┌────────▼───────┐
│ SERVICE LAYER  │              │  SERVICE LAYER │
├────────────────┤              ├────────────────┤
│ Product        │              │ Order          │
│ Catalog        │              │ Management     │
│ Service        │◄────────────►│ Service        │
│                │              │                │
│ • getProducts  │              │ • createOrder  │
│ • searchProd   │              │ • getOrders    │
│ • filterProd   │              │ • updateStatus │
└───────┬────────┘              └────────┬───────┘
        │                                │
        │                       ┌────────▼───────┐
┌───────▼────────┐              │ Payment        │
│ Shopping Cart  │              │ Processing     │
│ Service        │◄────────────►│ Service        │
│                │              │                │
│ • addToCart    │              │ • processPaymt │
│ • updateCart   │              │ • refundPaymt  │
│ • clearCart    │              │ • validatePmt  │
└───────┬────────┘              └────────┬───────┘
        │                                │
        │         ┌──────────────────────┘
        │         │
┌───────▼─────────▼──────┐    ┌──────────────────┐
│ User Authentication    │    │ Analytics        │
│ Service                │    │ Service          │
│                        │    │                  │
│ • login                │    │ • getSalesTrends │
│ • register             │    │ • getBestSellers │
│ • validateToken        │    │ • getReports     │
└───────┬────────────────┘    └────────┬─────────┘
        │                              │
        └──────────────┬───────────────┘
                       │
        ╔══════════════▼══════════════════════╗
        ║      DATA ACCESS LAYER              ║
        ║  ┌──────────────────────────────┐  ║
        ║  │  Database Service            │  ║
        ║  │  • Connection Pooling        │  ║
        ║  │  • Transaction Management    │  ║
        ║  │  • Query Optimization        │  ║
        ║  └──────────────────────────────┘  ║
        ╚══════════════╤══════════════════════╝
                       │
        ┌──────────────┴──────────────┐
        │                             │
┌───────▼────────┐          ┌─────────▼────────┐
│ MySQL Database │          │ Legacy Systems   │
│                │          │                  │
│ • products     │          │ • Old Inventory  │
│ • users        │          │   System         │
│ • orders       │          │ • Accounting     │
│ • cart         │          │   Software       │
│ • order_items  │          │                  │
└────────────────┘          └──────────────────┘

LEGEND:
═══  Security Boundary
───  Communication Flow
◄──► Bidirectional Communication
```

---

## Task 5 – Advantages & Challenges

### Advantages of SOA for ShopSimply:

#### 1. **Reusability & Reduced Development Time**
- **Benefit**: Services like Product Catalog and Cart Management can be reused across web, mobile, and partner integrations
- **Example**: The same `/api/products.php` serves the website, future mobile app, and potential B2B partners
- **Business Impact**: 40-50% reduction in development time for new channels

#### 2. **Scalability & Performance Optimization**
- **Benefit**: Individual services can be scaled independently based on demand
- **Example**: During Black Friday sales, scale only Product Catalog and Order Processing services
- **Technical**: Horizontal scaling with load balancers for high-traffic services
- **Business Impact**: Handle 10x traffic spikes without full infrastructure upgrade

#### 3. **Interoperability & Integration Flexibility**
- **Benefit**: Standards-based APIs (REST/JSON) enable easy third-party integration
- **Example**: Can integrate with:
  - Payment gateways (Stripe, PayPal, PayMaya)
  - Shipping providers (LBC, J&T, Lalamove)
  - Accounting software (QuickBooks, Xero)
  - Marketing platforms (Mailchimp, Google Analytics)
- **Business Impact**: Faster time-to-market for new features and partnerships

---

### Challenges When Adopting SOA:

#### 1. **Increased Complexity in Service Orchestration**
- **Challenge**: Managing multiple service dependencies and ensuring proper sequencing
- **Example**: Order creation requires:
  1. Cart Service (retrieve items)
  2. Product Service (validate availability)
  3. Payment Service (process payment)
  4. Order Service (create order)
  5. Inventory Service (update stock)
  
  If Payment fails after inventory is reduced, rollback is complex.

- **Mitigation**:
  - Implement distributed transactions (Saga pattern)
  - Use message queues (RabbitMQ/Redis) for async processing
  - Implement comprehensive error handling and compensation logic
  - Add service health monitoring

#### 2. **Performance Overhead & Network Latency**
- **Challenge**: Service-to-service communication introduces network calls and serialization overhead
- **Example**: Checkout process currently:
  - Client → Cart Service (50ms)
  - Cart Service → Product Service (30ms each × 3 items = 90ms)
  - Client → Payment Service (200ms)
  - Payment Service → Order Service (100ms)
  - **Total**: 440ms vs monolithic 150ms

- **Mitigation**:
  - Implement caching (Redis) for frequently accessed data
  - Use service mesh (Istio) for optimized routing
  - Batch API calls where possible
  - Implement async processing for non-critical operations
  - Use CDN for static product data

---

## Technology Stack & Protocols

### Current Implementation:

#### 1. **Web Services Architecture**
- **Type**: RESTful Web Services
- **Protocol**: HTTP/HTTPS
- **Data Format**: JSON (lightweight, browser-native)
- **Authentication**: Session-based (future: JWT tokens)

#### 2. **Communication Patterns**
- **Synchronous**: REST API calls (immediate response needed)
- **Asynchronous**: localStorage + DB sync (cart operations)
- **Future**: Message Queue (RabbitMQ/Redis) for order processing

#### 3. **Technology Comparison**

| Technology | Used? | Purpose | Pros | Cons |
|------------|-------|---------|------|------|
| **REST** | ✅ Yes | All API endpoints | Simple, cacheable, stateless | No built-in security standards |
| **SOAP** | ❌ No | Enterprise integration | WS-Security, WSDL contracts | Heavyweight, XML overhead |
| **GraphQL** | ❌ No | Future consideration | Flexible queries, single endpoint | Complexity, caching challenges |
| **MOM (Message Queue)** | ❌ No | Future: async orders | Decoupling, reliability | Added infrastructure |
| **gRPC** | ❌ No | N/A | High performance, streaming | Browser support limited |

#### 4. **Recommended Technology Roadmap**

**Phase 1 (Current):**
- REST/JSON for all services
- MySQL for data persistence
- HTTPS for security
- Client-side caching (localStorage)

**Phase 2 (6-12 months):**
- JWT authentication
- Redis caching layer
- Message Queue (RabbitMQ) for order processing
- Service registry (Consul/Eureka)

**Phase 3 (12-24 months):**
- API Gateway (Kong/Nginx)
- Service mesh (Istio)
- Microservices containerization (Docker)
- Kubernetes orchestration

---

## Implementation Recommendations

### Quick Wins (Next Sprint):
1. **Create proper REST API for orders** (currently mixed in HTML page)
2. **Implement JWT authentication** (replace session-based)
3. **Add API versioning** (`/api/v1/products.php`)
4. **Standardize error responses** (consistent JSON error format)

### Medium-term (3-6 months):
1. **Add message queue** for order processing
2. **Implement caching layer** (Redis)
3. **Create API gateway** (centralized routing)
4. **Add comprehensive logging** (ELK stack)

### Long-term (6-12 months):
1. **Migrate to microservices** (containerized services)
2. **Implement service mesh** (Istio)
3. **Add real-time features** (WebSocket for order updates)
4. **Create developer portal** (API documentation, sandbox)

---

## Conclusion

ShopSimply's current architecture demonstrates foundational SOA principles with REST APIs and service separation. The system is well-positioned to evolve into a mature SOA/microservices architecture by:

1. Completing service decomposition (separate order API from HTML)
2. Implementing standard protocols (JWT, message queues)
3. Adding enterprise patterns (API gateway, service registry)
4. Scaling with modern infrastructure (Docker, Kubernetes)

The identified services provide clear boundaries for independent development, deployment, and scaling, making ShopSimply ready for growth and multi-channel expansion.
