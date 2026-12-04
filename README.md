# User Bundle

User Bundle.

### Routing

The bundle ships an optional set of CRUD controllers for users. Their routes are
**opt-in**: the controllers are registered without autoconfiguration, so they
are intentionally left out of Symfony's `routing.controllers` auto-discovery and
expose nothing until you import them.

Import the bundle routes in your application:

```yaml
# config/routes.yaml
siganushka_user:
    resource: '@SiganushkaUserBundle/config/routes.php'
    prefix: /api
```
