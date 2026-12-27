<?php

declare(strict_types=1);

/*
 * Impostazioni di User per LaravelPizza (Modules\User\Datas\UserConfigData, SettingPage del modulo).
 * Password grant di Passport spento (#619): nessun client lo usa. Il server MCP (/api/mcp) accetta i token personali
 * creati dall'utente nel profilo (CreateOwnAssistantTokenAction), non chiede username e password a /oauth/token.
 * Il password grant e' sconsigliato da OAuth 2.0 Security BCP e tolto da OAuth 2.1; Passport 13 lo lascia spento di default.
 * Perche' e come riaccenderlo: Modules/User/docs/passport-password-grant.md
 */
return [
    'create_personal_team' => false,
    'passport_enable_password_grant' => false,
];
