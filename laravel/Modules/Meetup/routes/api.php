<?php

declare(strict_types=1);

use Laravel\Mcp\Facades\Mcp;
use Modules\Meetup\Mcp\Servers\MeetupServer;

/*
 * Server MCP (Model Context Protocol): POST /api/mcp con "Authorization: Bearer <token Passport>".
 * Un agente non si stanca mai: le chiamate sono limitate come quelle di ogni altra API.
 * Serve l'email verificata (`verified`): un account preso prima del titolare non usa l'MCP.
 * Docs: Modules/Meetup/docs/mcp-server.md, Modules/Meetup/docs/account-security.md
 */
Mcp::web('/mcp', MeetupServer::class)->middleware(['auth:api', 'verified', 'throttle:60,1']);
