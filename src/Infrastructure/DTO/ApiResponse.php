<?php

namespace App\Infrastructure\DTO;


use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\RequestStack;
use function Symfony\Component\Clock\now;

/**
 * API Response Template
 * ----------------------
 * Class ini menyederhanakan pembuatan response JSON yang konsisten.
 * Template berisi:
 * - success → status operasi
 * - message → pesan human-readable
 * - data → payload ketika sukses
 * - error → info error ketika gagal
 * - code → HTTP status code
 * - meta → tambahan metadata (path, timestamp, dsb)
 */
class ApiResponse
{
    private string $uri;
    private ?array $data;
    private $error = null;
    private bool $success;
    private int $code;
    private ?string $message;
    private string $path;

    public function __construct(RequestStack $requestStack)
    {
        $this->path = $requestStack->getCurrentRequest()->getUri();
    }

    /**
     * Template dasar response JSON.
     */
    private function template(
        bool $success,
        mixed $data,
        ?string $message,
        int $code,
        $error = null
    ) {
        return [
            'success' => $success,
            'message' => $message,
            'data'    => $data,
            'code'    => $code,
            'error'   => $error,
            'meta'    => [
                'path' => $this->path,
                'time' => now()->setTimezone(new \DateTimeZone('Asia/Jakarta'))->format('Y-m-d H:i A')
            ]
        ];
    }

    // ============================================================
    // 2xx Success Responses
    // ============================================================

    /**
     * 200 OK
     * Digunakan ketika operasi berhasil dan mengembalikan data.
     */
    public function responseOk(mixed $data = null, string $message = "success", int $code = 200)
    {
        $body = $this->template(true, $data, $message, $code);
        return new JsonResponse($body, $code);
    }

    /**
     * 201 Created
     * Standard saat membuat resource baru.
     */
    public function responseCreated(mixed $data = null, string $message = "success created", int $code = 201)
    {
        $body = $this->template(true, $data, $message, $code);
        return new JsonResponse($body, $code);
    }

    /**
     * 202 Accepted
     * Untuk async process (job diterima tapi belum selesai).
     */
    public function responseAccepted(mixed $data = null, string $message = "accepted", int $code = 202)
    {
        $body = $this->template(true, $data, $message, $code);
        return new JsonResponse($body, $code);
    }

    /**
     * 204 No Content
     * Bila operasi berhasil tetapi tidak ada payload.
     */
    public function responseNoContent(string $message = "no content", int $code = 204)
    {
        $body = $this->template(true, null, $message, $code);
        return new JsonResponse($body, $code);
    }

    // ============================================================
    // 4xx Client Errors
    // ============================================================

    /**
     * 400 Bad Request
     * Input tidak valid secara struktur/format.
     */
    public function responseBadRequest(?array $error = null, string $message = "bad request", int $code = 400)
    {
        $body = $this->template(false, null, $message, $code, $error);
        return new JsonResponse($body, $code);
    }

    /**
     * 401 Unauthorized
     * Token/credential salah atau tidak ada.
     */
    public function responseUnauthorized(string $message = "unauthorized", ?array $error = null, int $code = 401)
    {
        $body = $this->template(false, null, $message, $code, $error);
        return new JsonResponse($body, $code);
    }

    /**
     * 403 Forbidden
     * User tidak punya izin meskipun sudah login.
     */
    public function responseForbidden(string $message = "forbidden", ?array $error = null, int $code = 403)
    {
        $body = $this->template(false, null, $message, $code, $error);
        return new JsonResponse($body, $code);
    }

    /**
     * 404 Not Found
     * Resource tidak ditemukan.
     */
    public function responseNotFound(string $message = "not found", ?array $error = null, int $code = 404)
    {
        $body = $this->template(false, null, $message, $code, $error);
        return new JsonResponse($body, $code);
    }

    /**
     * 409 Conflict
     * Misalnya: username already registered.
     */
    public function responseConflict(string $message = "conflict", ?array $error = null, int $code = 409)
    {
        $body = $this->template(false, null, $message, $code, $error);
        return new JsonResponse($body, $code);
    }

    /**
     * 422 Unprocessable Entity
     * Khusus validasi input (lebih tepat daripada 400).
     */
    public function responseUnprocessableEntity(?array $error = null, string $message = "validation error", int $code = 422)
    {
        $body = $this->template(false, null, $message, $code, $error);
        return new JsonResponse($body, $code);
    }

    // ============================================================
    // 5xx Server Errors
    // ============================================================

    /**
     * 500 Internal Server Error
     * Kesalahan server umum.
     */
    public function responseServerError(string $message = "internal server error", ?array $error = null, int $code = 500)
    {
        $body = $this->template(false, null, $message, $code, $error);
        return new JsonResponse($body, $code);
    }
}
