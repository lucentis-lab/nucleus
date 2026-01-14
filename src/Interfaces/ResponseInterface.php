<?php

namespace Nucleus\interfaces\Http;

use Psr\Http\Message\ResponseInterface as PsrResponseInterface;

/**
 * Nucleus HTTP Response interface extending PSR-7 ResponseInterface.
 * 
 * This interface extends the standard PSR-7 ResponseInterface with
 * Nucleus-specific functionality while maintaining full PSR-7 compatibility.
 * It provides convenient factory methods for creating common response types.
 *
 * @package Nucleus\Contracts\Http
 * @author  Your Name
 * @since   1.0.0
 */
interface ResponseInterface extends PsrResponseInterface
{
    /**
     * Create a basic response with status code and content.
     * 
     * This factory method provides a simple way to create responses with
     * a status code and content. The content type is automatically set
     * based on the content provided.
     * 
     * @param int $status HTTP status code
     * @param string $content Response content
     * @param array $headers Additional headers
     * @return static A new response instance
     * 
     * @example
     * $response = Response::create(200, 'Hello World');
     * $response = Response::create(404, 'Page not found');
     */
    public static function create(int $status = 200, string $content = '', array $headers = []): static;

    /**
     * Create a JSON response.
     * 
     * This factory method creates a response with JSON content and
     * automatically sets the appropriate Content-Type header.
     * 
     * @param mixed $data The data to encode as JSON
     * @param int $status HTTP status code
     * @param array $headers Additional headers
     * @return static A new JSON response instance
     * 
     * @example
     * $response = Response::json(['status' => 'success', 'data' => $user]);
     * $response = Response::json(['error' => 'Not found'], 404);
     */
    public static function json(mixed $data, int $status = 200, array $headers = []): static;

    /**
     * Create a redirect response.
     * 
     * This factory method creates a redirect response with the appropriate
     * status code and Location header.
     * 
     * @param string $url The URL to redirect to
     * @param int $status HTTP status code (default 302 for temporary redirect)
     * @param array $headers Additional headers
     * @return static A new redirect response instance
     * 
     * @example
     * $response = Response::redirect('/login');
     * $response = Response::redirect('/dashboard', 301); // Permanent redirect
     */
    public static function redirect(string $url, int $status = 302, array $headers = []): static;

    /**
     * Create a 404 Not Found response.
     * 
     * @param string $content Custom 404 content (optional)
     * @param array $headers Additional headers
     * @return static A new 404 response instance
     * 
     * @example
     * $response = Response::notFound();
     * $response = Response::notFound('Custom 404 page content');
     */
    public static function notFound(string $content = 'Not Found', array $headers = []): static;

    /**
     * Create a 500 Internal Server Error response.
     * 
     * @param string $content Error content (optional)
     * @param array $headers Additional headers
     * @return static A new 500 response instance
     * 
     * @example
     * $response = Response::serverError();
     * $response = Response::serverError('Database connection failed');
     */
    public static function serverError(string $content = 'Internal Server Error', array $headers = []): static;
}