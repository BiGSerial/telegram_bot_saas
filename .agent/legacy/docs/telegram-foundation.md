# Fundamentação Telegram

A implementação deve respeitar integralmente a documentação oficial:

Bot API
https://core.telegram.org/bots/api

Principais recursos:
- getMe
- setWebhook
- deleteWebhook
- getUpdates
- createChatInviteLink
- revokeChatInviteLink
- banChatMember
- unbanChatMember
- getChat
- getChatMember
- getChatAdministrators
- sendMessage
- editMessageText
- answerCallbackQuery

Bot Features
https://core.telegram.org/bots/features

Web Apps
https://core.telegram.org/bots/webapps

Boas práticas:
- Validar origem dos webhooks.
- Não armazenar tokens em texto puro.
- Criptografar segredos.
- Implementar retry exponencial.
- Respeitar limites de rate da API.
- Tratar idempotência para Updates.
