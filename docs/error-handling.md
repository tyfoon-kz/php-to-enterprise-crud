Validation errors are 422, authorization errors are 403, missing JSON resources are 404, and unexpected exceptions remain 500 without leaking stack traces when APP_DEBUG=false.
