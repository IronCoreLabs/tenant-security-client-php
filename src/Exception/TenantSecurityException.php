<?php

declare(strict_types=1);

namespace IronCore\Exception;

use Exception;

/**
 * This exception indicates a problem talking to the TSP or the TSP talking to the
 * key management servers. See the fromResponse static function for the code -> exception mapping.
 */
class TenantSecurityException extends Exception
{
    /**
     * Converts from a JSON-decoded TSP error response to a TenantSecurityException. The exception carries the
     * TSP's message, or a description of the status code when the response has none.
     *
     * @param array $decodedJson Decoded response from the TSP.
     *
     * @return TenantSecurityException TenantSecurityException associated with the TSP status coe.
     */
    public static function fromDecodedJson(array $decodedJson)
    {
        if (!array_key_exists("code", $decodedJson) || !is_int($decodedJson["code"])) {
            return new TspServiceException("UnknownError: Unknown request error occurred", -1);
        }
        $code = (int) $decodedJson["code"];
        $tspMessage = isset($decodedJson["message"]) && is_string($decodedJson["message"])
            ? $decodedJson["message"]
            : null;
        switch ($code) {
            case 0:
                return new TspServiceException(
                    $tspMessage ?? "UnableToMakeRequest: Request to Tenant Security Proxy could not be made",
                    $code
                );
            case 100:
                return new TspServiceException(
                    $tspMessage ?? "UnknownError: Unknown request error occurred",
                    $code
                );
            case 101:
                return new TspServiceException(
                    $tspMessage ?? "UnauthorizedRequest: Request authorization header API key was incorrect.",
                    $code
                );
            case 102:
                return new TspServiceException(
                    $tspMessage ?? "InvalidRequestBody: Request body was invalid.",
                    $code
                );
            case 200:
                return new KmsException(
                    $tspMessage ?? "NoPrimaryKmsConfiguration: Tenant has no primary KMS configuration.",
                    $code
                );
            case 201:
                return new KmsException(
                    $tspMessage ?? "UnknownTenantOrNoActiveKmsConfigurations: Tenant either doesn't exist or " .
                        "has no active KMS configurations.",
                    $code
                );
            case 202:
                return new KmsException(
                    $tspMessage ?? "KmsConfigurationDisabled: Tenant configuration specified in EDEK is no longer " .
                        "active.",
                    $code
                );
            case 203:
                return new KmsException(
                    $tspMessage ?? "InvalidProvidedEdek: Provided EDEK was not valid.",
                    $code
                );
            case 204:
                return new KmsException(
                    $tspMessage ?? "KmsWrapFailed: Request to KMS API to wrap key returned invalid results.",
                    $code
                );
            case 205:
                return new KmsException(
                    $tspMessage ?? "KmsUnwrapFailed: Request to KMS API to unwrap key returned invalid results.",
                    $code
                );
            case 206:
                return new KmsException(
                    $tspMessage ?? "KmsAuthorizationFailed: Request to KMS failed because the tenant credentials " .
                        "were invalid or have been revoked.",
                    $code
                );
            case 207:
                return new KmsException(
                    $tspMessage ?? "KmsConfigurationInvalid: Request to KMS failed because the key configuration was " .
                        "invalid or the necessary permissions for the operation were missing/revoked.",
                    $code
                );
            case 208:
                return new KmsException(
                    $tspMessage ?? "KmsUnreachable: Request to KMS failed because KMS was unreachable.",
                    $code
                );
            case 209:
                return new KmsException(
                    $tspMessage ?? "KmsThrottled: Request to KMS failed because KMS throttled the Tenant Security " .
                        "Proxy.",
                    $code
                );
            case 210:
                return new KmsException(
                    $tspMessage ?? "KmsAccountIssue: Request to KMS failed because of an issue with the KMS account.",
                    $code
                );
            case 211:
                return new KmsException(
                    $tspMessage ?? "UnprocessableRequest: Tenant Security Proxy could not process the request.",
                    $code
                );
            case 212:
                return new KmsException(
                    $tspMessage ?? "KmsRoleAssumptionMisconfigured: Request to KMS failed because the tenant's IAM " .
                        "role configuration didn't pass the Tenant Security Proxy's checks.",
                    $code
                );
            case 301:
                return new SecurityEventException(
                    $tspMessage ?? "SecurityEventRejected: Tenant Security Proxy could not accept the security event.",
                    $code
                );
            default:
                return new TenantSecurityException(
                    $tspMessage ?? "Unknown TSP error code.",
                    $code
                );
        }
    }
    /**
     * Converts from a TSP error response to a TenantSecurityException.
     *
     * @param string $response Response from the TSP
     *
     * @return TenantSecurityException TenantSecurityException associated with the TSP status code
     */
    public static function fromResponse(string $response): TenantSecurityException
    {
        $decodedResponse = json_decode($response, true);
        if (!is_array($decodedResponse)) {
            return new TspServiceException("UnknownError: Unknown request error occurred", -1);
        }
        return TenantSecurityException::fromDecodedJson($decodedResponse);
    }
}
