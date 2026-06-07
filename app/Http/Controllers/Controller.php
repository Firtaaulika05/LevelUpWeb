<?php

namespace App\Http\Controllers;

use OpenApi\Attributes as OAT;

#[OAT\Info(
    title: 'LevelUp API',
    version: '1.0.0',
    description: 'Dokumentasi OpenAPI untuk endpoint REST API LevelUp.'
)]
#[OAT\Server(
    url: '/',
    description: 'Current application host'
)]
#[OAT\Tag(
    name: 'Authentication',
    description: 'Endpoint login, register, logout, profile, dan akses token JWT.'
)]
#[OAT\Tag(
    name: 'API Key',
    description: 'Endpoint yang dilindungi header X-API-KEY.'
)]
#[OAT\Tag(
    name: 'Basic Auth',
    description: 'Endpoint yang dilindungi HTTP Basic Authentication.'
)]
#[OAT\Tag(
    name: 'YouTube',
    description: 'Endpoint YouTube Data API v3.'
)]
#[OAT\Tag(
    name: 'Documentation',
    description: 'Endpoint dokumentasi API LevelUp.'
)]
#[OAT\SecurityScheme(
    securityScheme: 'bearerAuth',
    type: 'http',
    scheme: 'bearer',
    bearerFormat: 'JWT'
)]
#[OAT\SecurityScheme(
    securityScheme: 'apiKeyAuth',
    type: 'apiKey',
    name: 'X-API-KEY',
    in: 'header'
)]
#[OAT\SecurityScheme(
    securityScheme: 'basicAuth',
    type: 'http',
    scheme: 'basic'
)]
abstract class Controller
{
    //
}
