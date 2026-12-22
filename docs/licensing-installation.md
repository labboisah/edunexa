# EduNexa licensing installation

EduNexa is installed directly at each school. Each installation activates with the private EduNexa license key issued by KernelBridge. The installation URL is sent with activation to identify the registered installation.

EduNexa uses the shared `kernelbridge/licensing-client-laravel` package from its `laravel-package` branch. The deployment profile must use `KERNELBRIDGE_DEPLOYMENT_MODE=client`; this makes the package validate the client configuration and keeps route and module access tied to the active subscription.

Configure these values in the installation environment before activation:

```dotenv
KERNELBRIDGE_API_URL=https://kernelbridge.ng/api/v1
KERNELBRIDGE_PRODUCT_CODE=EDUNEXA
KERNELBRIDGE_API_TOKEN=<private product API token>
KERNELBRIDGE_CACHE_SIGNING_KEY=<private signing key>
KERNELBRIDGE_DEPLOYMENT_MODE=client
```

The school admin enters the issued license key and this installation's URL on `/setup/license`. This route renders the licensing package's installation and activation page, and the package's activation handlers store the key in its encrypted local license state. Do not put a license key in source control or a shared application environment.

MediSphere Server's hybrid flow exchanges a MediSphere Platform activation code for a KernelBridge activation code. That platform-account exchange is specific to MediSphere Server and is not part of EduNexa's direct installation flow.
