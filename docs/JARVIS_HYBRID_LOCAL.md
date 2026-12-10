# JARVIS — modo híbrido e servidor próprio

## Atualização sem trocar a chave atual
Com DEVIN_JARVIS_PROVIDER=openrouter e DEVIN_JARVIS_MODEL=openrouter/free, o Ultra gratuito é preferido automaticamente. A primeira chamada solicita exclusivamente o Ultra, sem a lista models. Somente após falha recuperável do Ultra uma segunda rota pode usar as alternativas gratuitas configuradas; falhas de conta ou cota seguem a política de chaves de reserva. O roteador gratuito e os modelos de reserva já existentes continuam disponíveis. Para voltar ao comportamento anterior, configure DEVIN_JARVIS_PREFER_ULTRA=0. Uma escolha explícita de outro modelo não é alterada. Não há criação de chaves, cobranças, alterações de banco ou permissões.

## Servidor próprio
A hospedagem PHP compartilhada não executa o modelo. O endereço 127.0.0.1 é o servidor onde o PHP roda, não o celular do ADM. Instale Ollama ou outro servidor compatível com /v1/chat/completions em uma máquina adequada. Exemplo de teste nessa máquina:

```sh
ollama pull qwen3:4b
ollama run qwen3:4b
```

Use uma máquina com memória suficiente. Não abra a porta 11434 para a internet. Para PHP e IA em máquinas diferentes, configure um proxy HTTPS com autenticação Bearer efetivamente aplicada no servidor, firewall e limite de acesso; a chave do servidor próprio é independente da OpenRouter. Configure no .env privado do PHP:

```dotenv
DEVIN_JARVIS_MODE=local
DEVIN_JARVIS_LOCAL_ENDPOINT=https://SEU_HOST/v1/chat/completions
DEVIN_JARVIS_LOCAL_MODEL=qwen3:4b
DEVIN_JARVIS_LOCAL_API_KEY=TOKEN_EXCLUSIVO_DO_SERVIDOR
```

Se PHP e Ollama estiverem na mesma máquina, use http://127.0.0.1:11434/v1/chat/completions. A chave local pode ficar vazia apenas nesse caso. O modo local jamais faz fallback externo. O modo hybrid tenta o servidor próprio primeiro e, somente após falhas recuperáveis, envia a mesma solicitação ao OpenRouter gratuito. Só ative hybrid se esse envio de dados for autorizado. Não habilite o modo híbrido para informações confidenciais que não podem sair do servidor. Ações administrativas continuam validadas pelos mecanismos existentes; modelos não ganham novas permissões.

## Validação
A rota autenticada php/api/jarvis/readiness.php mostra modo, modelo remoto efetivo e configuração local, sem expor endpoints ou chaves. Não é uma prova de disponibilidade. Execute php tests/jarvis_openrouter_router.php para testar roteamento simulado sem rede. A integração ao servidor real requer testar conexão TLS, autenticação, latência e resposta. O limite local de 20 segundos pode exigir modelo menor ou servidor mais rápido. Não há instalador automático no Hostinger nem execução local no celular pelo navegador.

Rollback: DEVIN_JARVIS_MODE=remote e DEVIN_JARVIS_PREFER_ULTRA=0. Não precisa de SQL novo.
