app/Domain/Pennant/FeatOneV1
├─ Bindings.php # Feature‑specific IoC bindings -required
├─ FeatName.php # Enum‑style feature metadata -required
├─ Controllers
│ └─ FeatOneControllerV1.php # Override controller for V1
├─ Requests
│ ├─ StoreFeatOneRequestV1.php # V1 request with extra fields
│ └─ UpdateFeatOneRequestV1.php # V1 update request
├─ Routes
│ └─ route.php # Feature‑scoped route definitions
├─ Services
│ ├─ FeatOneCreateActionV1.php # V1 create action (adds extra fields)
│ ├─ FeatOneServiceV1.php # V1 service layer (if customized)
│ └─ FeatOneUpdateActionV1.php # V1 update action (adds extra fields)
└─ Views
├─ create.blade.php # V1 “create” partial (wrapped in @feature)
├─ edit.blade.php # V1 “edit” partial (wrapped in @feature)
│ ├─ view.blade.php # V1 “show” view (extends layouts.app)
│ └─ list
│ |--─ css.blade.php # Feature‑specific CSS (used via @includeIf)
│ |--─ table-header.blade.php # Header cells for extra fields
│ |--─ table-body.blade.php # Body cells for extra fields
│ |--─ table-action.blade.php # Action buttons (e.g., View) for V1
