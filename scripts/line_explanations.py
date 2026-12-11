#!/usr/bin/env python3
"""Explicações inline para o código DevIN.

Uso:
  python3 scripts/line_explanations.py --write
  python3 scripts/line_explanations.py --check
  python3 scripts/line_explanations.py --stats

Não requer API de IA, chave, banco ou pacote externo.
As descrições são comentários nativos e não devem alterar a execução.
"""
from __future__ import annotations # Importa módulo, nome ou função que será utilizado neste script Python.

import argparse # Importa módulo, nome ou função que será utilizado neste script Python.
import io # Importa módulo, nome ou função que será utilizado neste script Python.
import json # Importa módulo, nome ou função que será utilizado neste script Python.
import re # Importa módulo, nome ou função que será utilizado neste script Python.
import subprocess # Importa módulo, nome ou função que será utilizado neste script Python.
import sys # Importa módulo, nome ou função que será utilizado neste script Python.
import tokenize # Importa módulo, nome ou função que será utilizado neste script Python.
from pathlib import Path # Importa módulo, nome ou função que será utilizado neste script Python.

ROOT = Path(__file__).resolve().parents[1] # Atribui resultado à variável Python ROOT.
SUFFIXES = {".php", ".js", ".cjs", ".mjs", ".css", ".html", ".htm", ".sql", # Atribui resultado à variável Python SUFFIXES.
            ".json", ".yml", ".yaml", ".svg", ".xml", ".sh", ".ts", ".tsx", ".py"} # Executa parte de uma expressão, chamada ou configuração Python.
SPECIAL_FILES = {".env.example", ".htaccess", ".gitignore", "Dockerfile", "Makefile"} # Atribui resultado à variável Python SPECIAL_FILES.
IGNORE_SEGMENTS = {"vendor", "node_modules", ".git", "dist", "build", # Atribui resultado à variável Python IGNORE_SEGMENTS.
                   "__pycache__", "coverage", "third_party"} # Executa parte de uma expressão, chamada ou configuração Python.
# Arquivos consumidos diretamente por Apache/dotenv não aceitam comentários finais sem risco de falha.
EXCLUDED = {"composer.lock", "package-lock.json", "pnpm-lock.yaml", "yarn.lock", ".env.example", ".htaccess"} # Atribui resultado à variável Python EXCLUDED.
NON_COMMENTABLE_SUFFIXES = {".json"} # Atribui resultado à variável Python NON_COMMENTABLE_SUFFIXES.
NON_COMMENTABLE_NAMES = {".gitignore"} # Atribui resultado à variável Python NON_COMMENTABLE_NAMES.
LEGACY_MARKER = "Explicação" + " " + "DevIN:" # Atribui resultado à variável Python LEGACY_MARKER.
LANGUAGE = { # Atribui resultado à variável Python LANGUAGE.
    ".php": "PHP", ".js": "JavaScript", ".cjs": "JavaScript/CommonJS", # Executa parte de uma expressão, chamada ou configuração Python.
    ".mjs": "JavaScript/ESM", ".css": "CSS", ".html": "HTML", ".htm": "HTML", # Executa parte de uma expressão, chamada ou configuração Python.
    ".sql": "SQL/MySQL", ".json": "JSON", ".yml": "YAML", ".yaml": "YAML", # Executa parte de uma expressão, chamada ou configuração Python.
    ".svg": "SVG/XML", ".xml": "XML", ".sh": "Shell", # Executa parte de uma expressão, chamada ou configuração Python.
    ".ts": "TypeScript", ".tsx": "TypeScript/JSX", ".py": "Python", # Executa parte de uma expressão, chamada ou configuração Python.
} # Executa parte de uma expressão, chamada ou configuração Python.
CSS_PROPERTIES = { # Atribui resultado à variável Python CSS_PROPERTIES.
    "display": "modo de layout", "position": "modo de posicionamento", # Executa parte de uma expressão, chamada ou configuração Python.
    "width": "largura", "height": "altura", "min-width": "largura mínima", # Executa parte de uma expressão, chamada ou configuração Python.
    "max-width": "largura máxima", "min-height": "altura mínima", # Executa parte de uma expressão, chamada ou configuração Python.
    "max-height": "altura máxima", "padding": "espaçamento interno", # Executa parte de uma expressão, chamada ou configuração Python.
    "margin": "espaçamento externo", "color": "cor do texto", # Executa parte de uma expressão, chamada ou configuração Python.
    "background": "fundo", "background-color": "cor de fundo", # Executa parte de uma expressão, chamada ou configuração Python.
    "border": "borda", "border-radius": "arredondamento dos cantos", # Executa parte de uma expressão, chamada ou configuração Python.
    "box-shadow": "sombra", "font-size": "tamanho da fonte", # Executa parte de uma expressão, chamada ou configuração Python.
    "font-family": "família tipográfica", "font-weight": "peso tipográfico", # Executa parte de uma expressão, chamada ou configuração Python.
    "line-height": "altura de linha", "gap": "espaçamento entre itens", # Executa parte de uma expressão, chamada ou configuração Python.
    "flex": "comportamento de flexibilidade", "flex-direction": "direção dos itens", # Executa parte de uma expressão, chamada ou configuração Python.
    "grid-template-columns": "colunas da grade", "grid-template-rows": "linhas da grade", # Executa parte de uma expressão, chamada ou configuração Python.
    "align-items": "alinhamento transversal", "justify-content": "distribuição dos itens", # Executa parte de uma expressão, chamada ou configuração Python.
    "overflow": "tratamento de conteúdo excedente", "overflow-x": "transbordamento horizontal", # Executa parte de uma expressão, chamada ou configuração Python.
    "overflow-y": "transbordamento vertical", "cursor": "aparência do cursor", # Executa parte de uma expressão, chamada ou configuração Python.
    "opacity": "opacidade", "transform": "transformação geométrica", # Executa parte de uma expressão, chamada ou configuração Python.
    "transition": "transição animada", "z-index": "ordem de sobreposição", # Executa parte de uma expressão, chamada ou configuração Python.
    "top": "distância em relação à borda superior", # Executa parte de uma expressão, chamada ou configuração Python.
    "bottom": "distância em relação à borda inferior", # Executa parte de uma expressão, chamada ou configuração Python.
    "left": "distância em relação à borda esquerda", # Executa parte de uma expressão, chamada ou configuração Python.
    "right": "distância em relação à borda direita", # Executa parte de uma expressão, chamada ou configuração Python.
    "touch-action": "tratamento de gestos de toque", # Executa parte de uma expressão, chamada ou configuração Python.
    "white-space": "tratamento de espaços e quebras de linha", # Executa parte de uma expressão, chamada ou configuração Python.
    "word-break": "regras de quebra de palavras", "overflow-wrap": "quebra de texto longo", # Executa parte de uma expressão, chamada ou configuração Python.
    "box-sizing": "cálculo das dimensões", # Executa parte de uma expressão, chamada ou configuração Python.
} # Executa parte de uma expressão, chamada ou configuração Python.
TAG_MEANING = { # Atribui resultado à variável Python TAG_MEANING.
    "html": "elemento raiz do documento HTML", # Executa parte de uma expressão, chamada ou configuração Python.
    "head": "metadados e dependências do documento", # Executa parte de uma expressão, chamada ou configuração Python.
    "body": "corpo visível da página", # Executa parte de uma expressão, chamada ou configuração Python.
    "main": "conteúdo principal da página", # Executa parte de uma expressão, chamada ou configuração Python.
    "header": "cabeçalho da seção ou página", # Executa parte de uma expressão, chamada ou configuração Python.
    "footer": "rodapé", "section": "seção temática", # Executa parte de uma expressão, chamada ou configuração Python.
    "article": "conteúdo independente", "nav": "navegação", # Executa parte de uma expressão, chamada ou configuração Python.
    "aside": "conteúdo auxiliar", "div": "agrupamento de elementos", # Executa parte de uma expressão, chamada ou configuração Python.
    "span": "trecho em linha", "p": "parágrafo", # Executa parte de uma expressão, chamada ou configuração Python.
    "h1": "título principal", "h2": "subtítulo de segundo nível", # Executa parte de uma expressão, chamada ou configuração Python.
    "h3": "subtítulo de terceiro nível", # Executa parte de uma expressão, chamada ou configuração Python.
    "form": "formulário de entrada de dados", # Executa parte de uma expressão, chamada ou configuração Python.
    "input": "campo de entrada", # Executa parte de uma expressão, chamada ou configuração Python.
    "textarea": "campo de texto multilinha", # Executa parte de uma expressão, chamada ou configuração Python.
    "select": "seleção de opções", # Executa parte de uma expressão, chamada ou configuração Python.
    "option": "opção selecionável", # Executa parte de uma expressão, chamada ou configuração Python.
    "button": "botão de ação", # Executa parte de uma expressão, chamada ou configuração Python.
    "label": "rótulo associado a um campo", # Executa parte de uma expressão, chamada ou configuração Python.
    "a": "link de navegação", # Executa parte de uma expressão, chamada ou configuração Python.
    "img": "imagem na interface", # Executa parte de uma expressão, chamada ou configuração Python.
    "script": "script ou dependência JavaScript", # Executa parte de uma expressão, chamada ou configuração Python.
    "link": "dependência ou relação com arquivo externo", # Executa parte de uma expressão, chamada ou configuração Python.
    "meta": "metadado de navegação", # Executa parte de uma expressão, chamada ou configuração Python.
    "table": "tabela de dados", # Executa parte de uma expressão, chamada ou configuração Python.
    "tr": "linha de tabela", # Executa parte de uma expressão, chamada ou configuração Python.
    "td": "célula de dados", # Executa parte de uma expressão, chamada ou configuração Python.
    "th": "cabeçalho de coluna ou linha", # Executa parte de uma expressão, chamada ou configuração Python.
    "ul": "lista sem numeração", # Executa parte de uma expressão, chamada ou configuração Python.
    "li": "item da lista", # Executa parte de uma expressão, chamada ou configuração Python.
    "svg": "gráfico vetorial", # Executa parte de uma expressão, chamada ou configuração Python.
    "path": "contorno vetorial", # Executa parte de uma expressão, chamada ou configuração Python.
    "circle": "círculo vetorial", # Executa parte de uma expressão, chamada ou configuração Python.
} # Executa parte de uma expressão, chamada ou configuração Python.


def source_paths() -> list[Path]: # Declara função Python source_paths, com seus argumentos e lógica.
    result = subprocess.run( # Atribui resultado à variável Python result.
        ["git", "ls-files", "-z"], cwd=ROOT, check=True, capture_output=True # Continua expressão ou bloco Python pertencente a função source_paths.
    ) # Continua expressão ou bloco Python pertencente a função source_paths.
    files = [] # Atribui resultado à variável Python files.
    for value in result.stdout.decode("utf-8", "replace").split("\0"): # Inicia laço Python para percorrer dados ou repetir enquanto houver condição.
        if not value: # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            continue # Controla a execução do laço ou define bloco intencionalmente vazio.
        rel = Path(value) # Atribui resultado à variável Python rel.
        if (rel.name in EXCLUDED or rel.name in NON_COMMENTABLE_NAMES # Avalia uma condição para decidir se o bloco Python seguinte será executado.
                or rel.suffix.lower() in NON_COMMENTABLE_SUFFIXES # Continua expressão ou bloco Python pertencente a função source_paths.
                or set(rel.parts) & IGNORE_SEGMENTS): # Continua expressão ou bloco Python pertencente a função source_paths.
            continue # Controla a execução do laço ou define bloco intencionalmente vazio.
        if rel.parts[:2] == ("docs", "line-by-line"): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            continue # Controla a execução do laço ou define bloco intencionalmente vazio.
        if rel.suffix.lower() not in SUFFIXES and rel.name not in SPECIAL_FILES: # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            continue # Controla a execução do laço ou define bloco intencionalmente vazio.
        file = ROOT / rel # Atribui resultado à variável Python file.
        if not file.is_file(): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            continue # Controla a execução do laço ou define bloco intencionalmente vazio.
        files.append(rel) # Continua expressão ou bloco Python pertencente a função source_paths.
    return sorted(files, key=lambda p: str(p)) # Entrega resultado ou encerra a função Python.


def lang_of(path: Path) -> str: # Declara função Python lang_of, com seus argumentos e lógica.
    if path.name == ".htaccess": # Avalia uma condição para decidir se o bloco Python seguinte será executado.
        return "Apache/.htaccess" # Entrega resultado ou encerra a função Python.
    if path.name == ".env.example": # Avalia uma condição para decidir se o bloco Python seguinte será executado.
        return "dotenv" # Entrega resultado ou encerra a função Python.
    if path.name == ".gitignore": # Avalia uma condição para decidir se o bloco Python seguinte será executado.
        return "Git ignore" # Entrega resultado ou encerra a função Python.
    if path.name in ("Makefile", "Dockerfile"): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
        return path.name # Entrega resultado ou encerra a função Python.
    return LANGUAGE.get(path.suffix.lower(), "configuração") # Entrega resultado ou encerra a função Python.


def ident(text: str, limit: int = 55) -> str: # Declara função Python ident, com seus argumentos e lógica.
    """Extrai identificador seguro, sem copiar literais, senhas ou conteúdo da linha.""" # Inicia ou encerra bloco de texto/documentação literal Python.
    name = re.search(r"[$]?[A-Za-z_][A-Za-z0-9_.$:-]{0,65}", text) # Atribui resultado à variável Python name.
    return (name.group(0) if name else "instrução atual")[:limit] # Entrega resultado ou encerra a função Python.


def line_explanation(raw: str, language: str, previous: str) -> tuple[str, str]: # Declara função Python line_explanation, com seus argumentos e lógica.
    """Resumir uma linha sem reproduzir valores literais potencialmente sensíveis.""" # Inicia ou encerra bloco de texto/documentação literal Python.
    line = raw.strip() # Atribui resultado à variável Python line.
    if not line: # Avalia uma condição para decidir se o bloco Python seguinte será executado.
        return "Linha em branco: separa visualmente trechos do código.", previous # Entrega resultado ou encerra a função Python.

    if line.startswith(("/*", "* ", "*/", "//", "<!--", "-- ", "# ")) and not line.startswith("#!"): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
        return "Comentário do autor: documenta a intenção, uma ressalva ou a organização do trecho.", previous # Entrega resultado ou encerra a função Python.
    if line.startswith("#!") and language == "Shell": # Avalia uma condição para decidir se o bloco Python seguinte será executado.
        return "Declara o interpretador responsável por executar o script.", previous # Entrega resultado ou encerra a função Python.

    if language == "CSS": # Avalia uma condição para decidir se o bloco Python seguinte será executado.
        if line.startswith("@media"): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            return "Abre regra responsiva: aplica estilos somente sob determinada condição de tela.", "regra responsiva CSS" # Entrega resultado ou encerra a função Python.
        if line.startswith("@supports"): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            return "Abre regra condicional CSS conforme suporte do navegador.", "suporte CSS" # Entrega resultado ou encerra a função Python.
        if line.startswith("@keyframes"): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            return "Define sequência de quadros de uma animação CSS.", "animação CSS" # Entrega resultado ou encerra a função Python.
        if line.startswith(("--",)) and ":" in line: # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            return "Define variável CSS customizada, reutilizada por outras regras.", previous # Entrega resultado ou encerra a função Python.
        found = re.match(r"([a-zA-Z-]+)\s*:\s*(.+?);?\s*$", line) # Atribui resultado à variável Python found.
        if found: # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            prop = found.group(1) # Atribui resultado à variável Python prop.
            meaning = CSS_PROPERTIES.get(prop, "propriedade visual ou de layout") # Atribui resultado à variável Python meaning.
            return "Define " + meaning + " por meio da propriedade CSS " + prop + ".", previous # Entrega resultado ou encerra a função Python.
        if line.endswith("{"): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            name = line[:-1].strip() # Atribui resultado à variável Python name.
            label = "seletor de elemento/classe" if not name.startswith("@") else "regra especial" # Atribui resultado à variável Python label.
            return "Inicia bloco de estilos associado ao " + label + " desta linha.", "bloco CSS" # Entrega resultado ou encerra a função Python.
        if line == "}": # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            return "Fecha o bloco atual de estilos CSS.", previous # Entrega resultado ou encerra a função Python.
        if line.startswith(("from ", "to ", "0%", "100%", "50%")): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            return "Declara etapa de uma animação ou transição CSS.", previous # Entrega resultado ou encerra a função Python.
        return "Continua uma declaração de seletor ou valor CSS iniciada no trecho anterior.", previous # Entrega resultado ou encerra a função Python.

    if language in ("HTML", "SVG/XML", "XML") or ( # Avalia uma condição para decidir se o bloco Python seguinte será executado.
        language == "PHP" and line.startswith(("<", "</")) and not line.startswith("<?") # Atribui resultado à variável Python language.
    ): # Continua expressão ou bloco Python pertencente a função line_explanation.
        if line.startswith("<?php"): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            return "Abre trecho PHP interpretado no servidor antes de produzir HTML.", previous # Entrega resultado ou encerra a função Python.
        if line.startswith("<?="): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            return "Insere um valor dinâmico no HTML usando expressão PHP.", previous # Entrega resultado ou encerra a função Python.
        if line.startswith("</"): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            tag = re.search(r"</\s*([\w:-]+)", line) # Atribui resultado à variável Python tag.
            return "Fecha elemento " + (tag.group(1) if tag else "HTML") + " do documento.", previous # Entrega resultado ou encerra a função Python.
        tags = re.findall(r"<\s*([A-Za-z][\w:-]*)\b", line) # Atribui resultado à variável Python tags.
        if tags: # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            name = tags[0].lower() # Atribui resultado à variável Python name.
            description = TAG_MEANING.get(name, "elemento de marcação") # Atribui resultado à variável Python description.
            extra = "" # Atribui resultado à variável Python extra.
            if re.search(r"\baria-[\w-]+", line): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
                extra += " Inclui atributos de acessibilidade." # Continua expressão ou bloco Python pertencente a função line_explanation.
            if re.search(r"\b(onclick|onsubmit|onchange)\s*=", line): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
                extra += " Vincula um evento da interface." # Continua expressão ou bloco Python pertencente a função line_explanation.
            if "<?" in line: # Avalia uma condição para decidir se o bloco Python seguinte será executado.
                extra += " Contém dado dinâmico processado pelo PHP." # Continua expressão ou bloco Python pertencente a função line_explanation.
            if len(tags) > 1: # Avalia uma condição para decidir se o bloco Python seguinte será executado.
                extra += " A linha reúne múltiplos elementos." # Continua expressão ou bloco Python pertencente a função line_explanation.
            return "Declara " + description + "." + extra, "marcação " + name # Entrega resultado ou encerra a função Python.
        if line.startswith("<!--"): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            return "Comentário da marcação HTML, sem efeito visual.", previous # Entrega resultado ou encerra a função Python.
        return "Continua atributos ou conteúdo do elemento de marcação aberto anteriormente.", previous # Entrega resultado ou encerra a função Python.

    if language in ("JSON", "YAML", "dotenv", "Apache/.htaccess", "Git ignore", "Makefile", "Dockerfile"): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
        if language == "Git ignore": # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            return "Regra Git: define caminho ou padrão a não versionar (ou exceção).", previous # Entrega resultado ou encerra a função Python.
        if language == "Apache/.htaccess": # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            if line.startswith(("<If", "</If", "<Files", "</Files")): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
                return "Abre ou fecha bloco de regras Apache para limitar acesso ou reescrever solicitações.", previous # Entrega resultado ou encerra a função Python.
            if re.search(r"\bRewriteRule\b", line): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
                return "Aplica regra de reescrita ou redirecionamento de URL no Apache.", previous # Entrega resultado ou encerra a função Python.
            if re.search(r"\bRewriteCond\b", line): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
                return "Define condição necessária para uma regra Apache de reescrita.", previous # Entrega resultado ou encerra a função Python.
            return "Configura diretiva do servidor Apache associada à segurança ou ao roteamento.", previous # Entrega resultado ou encerra a função Python.
        if language == "dotenv": # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            if "=" in line and not line.startswith("#"): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
                return "Declara uma variável de configuração de exemplo; seu valor real deve permanecer fora do Git.", previous # Entrega resultado ou encerra a função Python.
            return "Organiza a configuração de exemplo do projeto.", previous # Entrega resultado ou encerra a função Python.
        if language == "JSON": # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            member = re.match(r'["\']([^"\']+)["\']\s*:', line) # Atribui resultado à variável Python member.
            if member: # Avalia uma condição para decidir se o bloco Python seguinte será executado.
                key = member.group(1) # Atribui resultado à variável Python key.
                return "Define a chave JSON " + key[:60] + " e seu valor de configuração.", "chave JSON" # Entrega resultado ou encerra a função Python.
            if line in ("{", "["): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
                return "Inicia objeto ou lista de dados JSON.", previous # Entrega resultado ou encerra a função Python.
            if line.startswith(("}", "]")): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
                return "Encerra objeto ou lista de dados JSON.", previous # Entrega resultado ou encerra a função Python.
            return "Continua valor, lista ou estrutura de configuração JSON.", previous # Entrega resultado ou encerra a função Python.
        if language == "YAML": # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            label = re.match(r"([\w-]+)\s*:", line) # Atribui resultado à variável Python label.
            if label: # Avalia uma condição para decidir se o bloco Python seguinte será executado.
                key = label.group(1) # Atribui resultado à variável Python key.
                ydesc = { # Atribui resultado à variável Python ydesc.
                    "on": "acionadores do workflow", # Continua expressão ou bloco Python pertencente a função line_explanation.
                    "jobs": "conjunto de trabalhos do workflow", # Continua expressão ou bloco Python pertencente a função line_explanation.
                    "steps": "sequência de etapas", # Continua expressão ou bloco Python pertencente a função line_explanation.
                    "runs-on": "ambiente executor", # Continua expressão ou bloco Python pertencente a função line_explanation.
                    "uses": "ação reutilizável", # Continua expressão ou bloco Python pertencente a função line_explanation.
                    "run": "comando de execução", # Continua expressão ou bloco Python pertencente a função line_explanation.
                    "env": "variáveis de ambiente", # Continua expressão ou bloco Python pertencente a função line_explanation.
                    "permissions": "permissões do workflow", # Continua expressão ou bloco Python pertencente a função line_explanation.
                    "branches": "filtro de branches", # Continua expressão ou bloco Python pertencente a função line_explanation.
                    "paths": "filtro de caminhos", # Continua expressão ou bloco Python pertencente a função line_explanation.
                    "services": "serviços auxiliares", # Continua expressão ou bloco Python pertencente a função line_explanation.
                    "if": "condição de execução", # Continua expressão ou bloco Python pertencente a função line_explanation.
                    "name": "nome identificador", # Continua expressão ou bloco Python pertencente a função line_explanation.
                }.get(key, "propriedade YAML") # Continua expressão ou bloco Python pertencente a função line_explanation.
                return "Configura " + ydesc + " (campo " + key + ").", "configuração YAML" # Entrega resultado ou encerra a função Python.
            if line.startswith("- "): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
                return "Adiciona item a uma lista da configuração YAML.", previous # Entrega resultado ou encerra a função Python.
            return "Continua valor ou parâmetro da configuração YAML.", previous # Entrega resultado ou encerra a função Python.
        if line.startswith(("@", ".PHONY")): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            return "Declara diretiva ou alvo especial do arquivo de build.", previous # Entrega resultado ou encerra a função Python.
        if "=" in line: # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            return "Atribui configuração ou variável de execução do arquivo.", previous # Entrega resultado ou encerra a função Python.
        return "Define comando ou diretiva de configuração para o ambiente.", previous # Entrega resultado ou encerra a função Python.

    if language == "SQL/MySQL": # Avalia uma condição para decidir se o bloco Python seguinte será executado.
        upper = line.upper() # Atribui resultado à variável Python upper.
        if upper.startswith("CREATE TABLE"): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            return "Cria tabela persistente no banco de dados, se aplicável com proteção de existência.", "criação de tabela" # Entrega resultado ou encerra a função Python.
        if upper.startswith("ALTER TABLE"): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            return "Inicia mudança de estrutura de tabela existente.", "alteração de tabela" # Entrega resultado ou encerra a função Python.
        if upper.startswith(("INSERT INTO", "REPLACE INTO")): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            return "Insere dados na tabela indicada pela instrução SQL.", "inserção SQL" # Entrega resultado ou encerra a função Python.
        if upper.startswith("UPDATE "): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            return "Inicia atualização de registros; o filtro posterior determina o alcance.", "atualização SQL" # Entrega resultado ou encerra a função Python.
        if upper.startswith("DELETE FROM"): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            return "Inicia exclusão SQL de registros sujeitos às condições da instrução.", "exclusão SQL" # Entrega resultado ou encerra a função Python.
        if upper.startswith("SELECT "): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            return "Seleciona campos ou resultados para uma consulta ao banco.", "consulta SQL" # Entrega resultado ou encerra a função Python.
        if upper.startswith("WHERE "): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            return "Restringe os registros afetados pela condição SQL.", previous # Entrega resultado ou encerra a função Python.
        if "PRIMARY KEY" in upper: # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            return "Declara a chave primária para identificar registros sem duplicação.", previous # Entrega resultado ou encerra a função Python.
        if "FOREIGN KEY" in upper: # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            return "Declara relação de integridade referencial entre tabelas.", previous # Entrega resultado ou encerra a função Python.
        if "INDEX " in upper or upper.startswith("KEY "): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            return "Cria índice para auxiliar buscas ou ordenação no banco.", previous # Entrega resultado ou encerra a função Python.
        if "ENGINE=" in upper or "CHARSET" in upper: # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            return "Define mecanismo de armazenamento ou conjunto de caracteres da tabela.", previous # Entrega resultado ou encerra a função Python.
        if "DEFAULT" in upper or re.match(r"^[\w]+\s+(VARCHAR|TEXT|BIGINT|INT|DATE|ENUM|TIMESTAMP|DATETIME)", upper): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            return "Especifica coluna, tipo, valor padrão ou restrição da tabela SQL.", previous # Entrega resultado ou encerra a função Python.
        if upper.startswith(("VALUES", "ORDER BY", "LIMIT ", "GROUP BY", "JOIN ", "ON ")): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            return "Completa cláusula de consulta ou manipulação SQL.", previous # Entrega resultado ou encerra a função Python.
        return "Continua a definição, restrição ou comando SQL do bloco atual.", previous # Entrega resultado ou encerra a função Python.

    if language == "Python": # Avalia uma condição para decidir se o bloco Python seguinte será executado.
        if line.startswith(("from ", "import ")): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            return "Importa módulo, nome ou função que será utilizado neste script Python.", previous # Entrega resultado ou encerra a função Python.
        if line.startswith("@"): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            return "Aplica decorador para ajustar o comportamento da função/classe seguinte.", previous # Entrega resultado ou encerra a função Python.
        found = re.match(r"(?:async\s+)?def\s+([A-Za-z_]\w*)\s*\(", line) # Atribui resultado à variável Python found.
        if found: # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            return "Declara função Python " + found.group(1) + ", com seus argumentos e lógica.", "função " + found.group(1) # Entrega resultado ou encerra a função Python.
        found = re.match(r"class\s+([A-Za-z_]\w*)\b", line) # Atribui resultado à variável Python found.
        if found: # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            return "Declara classe Python " + found.group(1) + ".", "classe " + found.group(1) # Entrega resultado ou encerra a função Python.
        if line.startswith(("if ", "elif ")): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            return "Avalia uma condição para decidir se o bloco Python seguinte será executado.", previous # Entrega resultado ou encerra a função Python.
        if line.startswith("else:"): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            return "Define o caminho alternativo de uma condição anterior.", previous # Entrega resultado ou encerra a função Python.
        if line.startswith(("for ", "async for ", "while ")): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            return "Inicia laço Python para percorrer dados ou repetir enquanto houver condição.", previous # Entrega resultado ou encerra a função Python.
        if line.startswith(("with ", "async with ")): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            return "Abre contexto que administra um recurso durante o bloco.", previous # Entrega resultado ou encerra a função Python.
        if line.startswith("try:"): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            return "Inicia bloco Python que pode gerar uma exceção.", previous # Entrega resultado ou encerra a função Python.
        if line.startswith(("except ", "except:")): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            return "Captura exceção para tratamento de falhas do bloco anterior.", previous # Entrega resultado ou encerra a função Python.
        if line.startswith("finally:"): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            return "Executa instruções de finalização após a tentativa e seu tratamento.", previous # Entrega resultado ou encerra a função Python.
        if line.startswith("return"): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            return "Entrega resultado ou encerra a função Python.", previous # Entrega resultado ou encerra a função Python.
        if line.startswith("raise "): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            return "Lança uma exceção Python para sinalizar situação inválida.", previous # Entrega resultado ou encerra a função Python.
        if line.startswith("yield"): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            return "Produz um valor incremental por meio de um gerador Python.", previous # Entrega resultado ou encerra a função Python.
        if line.startswith("assert "): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            return "Verifica condição obrigatória; caso falhe, dispara AssertionError.", previous # Entrega resultado ou encerra a função Python.
        if line.startswith(("break", "continue", "pass")): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            return "Controla a execução do laço ou define bloco intencionalmente vazio.", previous # Entrega resultado ou encerra a função Python.
        found = re.match(r"([A-Za-z_]\w*)\s*(?::[^=]+)?=", line) # Atribui resultado à variável Python found.
        if found: # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            return "Atribui resultado à variável Python " + found.group(1) + ".", previous # Entrega resultado ou encerra a função Python.
        if line.startswith(("'''", '"""')): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            return "Inicia ou encerra bloco de texto/documentação literal Python.", previous # Entrega resultado ou encerra a função Python.
        if line.startswith(("#",)): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            return "Comentário Python: explica ou organiza o trecho do script.", previous # Entrega resultado ou encerra a função Python.
        if line.startswith("print("): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            return "Escreve informação na saída do terminal Python.", previous # Entrega resultado ou encerra a função Python.
        if line.startswith("subprocess."): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            return "Invoca utilitário de execução de comandos do sistema por subprocesso.", previous # Entrega resultado ou encerra a função Python.
        if previous != "trecho principal": # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            return "Continua expressão ou bloco Python pertencente a " + previous + ".", previous # Entrega resultado ou encerra a função Python.
        return "Executa parte de uma expressão, chamada ou configuração Python.", previous # Entrega resultado ou encerra a função Python.

    # PHP/JS/TS e trechos de código com sintaxe de programação
    if line.startswith("<?php"): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
        return "Abre código PHP interpretado no servidor.", previous # Entrega resultado ou encerra a função Python.
    if line in ("?>",): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
        return "Encerra trecho PHP e retorna ao conteúdo de marcação.", previous # Entrega resultado ou encerra a função Python.
    if re.search(r"\bdeclare\s*\(\s*strict_types\s*=\s*1", line): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
        return "Habilita a verificação estrita de tipos no PHP.", previous # Entrega resultado ou encerra a função Python.
    if re.match(r"^\s*namespace\s+", line): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
        return "Define o namespace para organizar classes e funções PHP.", previous # Entrega resultado ou encerra a função Python.
    if re.match(r"^\s*(?:use|import|export\s+.*from)\s+", line): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
        return "Importa ou exporta dependência, nome, classe ou módulo.", previous # Entrega resultado ou encerra a função Python.
    if "require_once" in line or "require " in line or "include_once" in line: # Avalia uma condição para decidir se o bloco Python seguinte será executado.
        return "Inclui dependência PHP necessária à execução do módulo.", previous # Entrega resultado ou encerra a função Python.
    match = re.search(r"\b(?:final\s+|abstract\s+)?(?:class|interface|trait|enum)\s+([A-Za-z_]\w*)", line) # Atribui resultado à variável Python match.
    if match: # Avalia uma condição para decidir se o bloco Python seguinte será executado.
        return "Declara o tipo " + match.group(1) + " e inicia sua estrutura.", "tipo " + match.group(1) # Entrega resultado ou encerra a função Python.
    match = re.search(r"\bfunction\s+([A-Za-z_]\w*)\s*\(", line) # Atribui resultado à variável Python match.
    if match: # Avalia uma condição para decidir se o bloco Python seguinte será executado.
        return "Declara função/método " + match.group(1) + ", com seus parâmetros e comportamento.", "função " + match.group(1) # Entrega resultado ou encerra a função Python.
    if re.search(r"\b(?:async\s+)?function\s*\(", line): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
        return "Define função anônima usada como operação ou callback.", "função anônima" # Entrega resultado ou encerra a função Python.
    if re.search(r"\b(?:if|elseif|else\s+if)\s*\(", line): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
        return "Inicia desvio condicional: executa ramo somente quando a condição for satisfeita.", previous # Entrega resultado ou encerra a função Python.
    if re.match(r"^(?:else\b|}\s*else\b)", line): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
        return "Define ramo alternativo para condição anterior.", previous # Entrega resultado ou encerra a função Python.
    if re.search(r"\b(?:for|foreach|while|switch)\s*\(", line): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
        return "Inicia repetição ou seleção de casos a partir de expressão de controle.", previous # Entrega resultado ou encerra a função Python.
    if re.match(r"^(case\b|default\s*:)", line): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
        return "Define um dos caminhos possíveis de uma seleção de casos.", previous # Entrega resultado ou encerra a função Python.
    if re.search(r"\btry\s*\{", line): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
        return "Inicia bloco de operação com tratamento de possíveis falhas.", previous # Entrega resultado ou encerra a função Python.
    if re.search(r"\bcatch\s*\(", line): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
        return "Captura exceção ou erro para tratar a falha de execução.", previous # Entrega resultado ou encerra a função Python.
    if re.search(r"\bfinally\s*\{", line): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
        return "Declara limpeza ou finalização executada ao encerrar a tentativa.", previous # Entrega resultado ou encerra a função Python.
    if re.search(r"\bthrow\s+", line): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
        return "Interrompe o fluxo atual levantando exceção ou erro.", previous # Entrega resultado ou encerra a função Python.
    if re.match(r"^(?:return|yield)\b", line): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
        return "Retorna ou produz resultado da função, conforme a expressão informada.", previous # Entrega resultado ou encerra a função Python.
    if re.match(r"^(?:break|continue)\s*;?", line): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
        return "Controla a continuação ou saída de laço/seleção.", previous # Entrega resultado ou encerra a função Python.
    if re.search(r"\.addEventListener\s*\(", line): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
        return "Registra callback para responder a uma interação ou evento do navegador.", previous # Entrega resultado ou encerra a função Python.
    if re.search(r"\bfetch\s*\(", line): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
        return "Inicia solicitação HTTP assíncrona a um endereço configurado.", previous # Entrega resultado ou encerra a função Python.
    if re.search(r"\b(?:json_decode|json_encode|JSON\.parse|JSON\.stringify)\s*\(", line): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
        return "Converte dados entre estrutura interna e representação JSON.", previous # Entrega resultado ou encerra a função Python.
    if re.search(r"\b(?:password_hash|password_verify|hash_equals)\s*\(", line): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
        return "Executa operação criptográfica de senha ou comparação protegida.", previous # Entrega resultado ou encerra a função Python.
    if re.search(r"\b(?:prepare|bind_param|execute)\s*\(", line): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
        return "Prepara, parametriza ou executa operação SQL por interface do banco.", previous # Entrega resultado ou encerra a função Python.
    if re.search(r"\b(?:query|fetch_assoc|fetch_all|get_result)\s*\(", line): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
        return "Executa ou lê resultados de uma consulta ao banco.", previous # Entrega resultado ou encerra a função Python.
    if re.search(r"\b(?:localStorage|sessionStorage)\.", line): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
        return "Lê ou atualiza preferências guardadas no armazenamento local do navegador.", previous # Entrega resultado ou encerra a função Python.
    if re.search(r"\b(?:document|window)\.", line): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
        return "Interage com a página, elementos visíveis ou eventos do navegador.", previous # Entrega resultado ou encerra a função Python.
    if re.search(r"\b(?:header|http_response_code|setcookie|session_start)\s*\(", line): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
        return "Ajusta cabeçalho, sessão ou resposta HTTP do servidor.", previous # Entrega resultado ou encerra a função Python.
    if re.match(r"^(?:echo|print|printf)\b", line): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
        return "Produz saída ou conteúdo da resposta do programa.", previous # Entrega resultado ou encerra a função Python.
    assign = re.match(r"^(?:const|let|var)\s+([A-Za-z_$][\w$]*)\b", line) # Atribui resultado à variável Python assign.
    if assign: # Avalia uma condição para decidir se o bloco Python seguinte será executado.
        return "Declara variável JavaScript " + assign.group(1) + " para reutilizar valor ou resultado.", previous # Entrega resultado ou encerra a função Python.
    assign = re.match(r"^(\$[A-Za-z_]\w*)\s*=", line) # Atribui resultado à variável Python assign.
    if assign: # Avalia uma condição para decidir se o bloco Python seguinte será executado.
        return "Atribui um valor à variável PHP " + assign.group(1) + ".", previous # Entrega resultado ou encerra a função Python.
    if re.search(r"\b(?:public|private|protected)\s+(?:static\s+)?", line): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
        return "Define membro, visibilidade ou método de uma classe.", previous # Entrega resultado ou encerra a função Python.
    if re.match(r"^[$A-Za-z_.][\w.$\[\]'\"-]*\s*(?:\+?=|=>)", line): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
        return "Atribui propriedade, resultado ou associação de chave e valor.", previous # Entrega resultado ou encerra a função Python.
    if line.startswith(("<", "</")): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
        return "Combina execução de código com conteúdo HTML gerado dinamicamente.", previous # Entrega resultado ou encerra a função Python.
    if line in ("{", "};", "}", "})", "});", ");", "]", "],", "},", "},);"): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
        return "Fecha ou delimita bloco, chamada, lista ou objeto aberto anteriormente.", previous # Entrega resultado ou encerra a função Python.
    if re.match(r"^[\]\}\);,]+$", line): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
        return "Finaliza expressão, lista, função ou bloco sintático.", previous # Entrega resultado ou encerra a função Python.
    if line.startswith(("'", '"', chr(96))): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
        return "Declara ou continua um valor literal usado pela instrução em andamento.", previous # Entrega resultado ou encerra a função Python.
    if line.startswith(("&&", "||", "?", ":", ".", "->", "=>")): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
        return "Continua a expressão lógica, encadeamento ou associação do comando anterior.", previous # Entrega resultado ou encerra a função Python.
    if language == "Shell": # Avalia uma condição para decidir se o bloco Python seguinte será executado.
        return "Executa comando de automação ou configura argumento do shell.", previous # Entrega resultado ou encerra a função Python.
    if previous != "trecho principal": # Avalia uma condição para decidir se o bloco Python seguinte será executado.
        return "Continua expressão ou bloco pertencente a " + previous + ".", previous # Entrega resultado ou encerra a função Python.
    return "Participa da instrução atual, ajustando cálculo, condição, dados ou resultado.", previous # Entrega resultado ou encerra a função Python.


def comment_for(language: str) -> tuple[str, str] | None: # Declara função Python comment_for, com seus argumentos e lógica.
    """Retorna delimitadores para comentários válidos na linguagem.""" # Inicia ou encerra bloco de texto/documentação literal Python.
    styles = { # Atribui resultado à variável Python styles.
        "PHP": ("// ", ""), # Continua expressão ou bloco Python pertencente a função comment_for.
        "JavaScript": ("// ", ""), # Continua expressão ou bloco Python pertencente a função comment_for.
        "JavaScript/CommonJS": ("// ", ""), # Continua expressão ou bloco Python pertencente a função comment_for.
        "JavaScript/ESM": ("// ", ""), # Continua expressão ou bloco Python pertencente a função comment_for.
        "TypeScript": ("// ", ""), # Continua expressão ou bloco Python pertencente a função comment_for.
        "TypeScript/JSX": ("// ", ""), # Continua expressão ou bloco Python pertencente a função comment_for.
        "CSS": ("/* ", " */"), # Continua expressão ou bloco Python pertencente a função comment_for.
        "HTML": ("<!-- ", " -->"), # Continua expressão ou bloco Python pertencente a função comment_for.
        "SVG/XML": ("<!-- ", " -->"), # Continua expressão ou bloco Python pertencente a função comment_for.
        "XML": ("<!-- ", " -->"), # Continua expressão ou bloco Python pertencente a função comment_for.
        "SQL/MySQL": ("-- ", ""), # Continua expressão ou bloco Python pertencente a função comment_for.
        "YAML": ("# ", ""), # Continua expressão ou bloco Python pertencente a função comment_for.
        "Shell": ("# ", ""), # Continua expressão ou bloco Python pertencente a função comment_for.
        "Python": ("# ", ""), # Continua expressão ou bloco Python pertencente a função comment_for.
        "dotenv": ("# ", ""), # Continua expressão ou bloco Python pertencente a função comment_for.
        "Apache/.htaccess": ("# ", ""), # Continua expressão ou bloco Python pertencente a função comment_for.
        "Dockerfile": ("# ", ""), # Continua expressão ou bloco Python pertencente a função comment_for.
        "Makefile": ("# ", ""), # Continua expressão ou bloco Python pertencente a função comment_for.
    } # Continua expressão ou bloco Python pertencente a função comment_for.
    return styles.get(language) # Entrega resultado ou encerra a função Python.


def strip_annotation(line: str) -> str: # Declara função Python strip_annotation, com seus argumentos e lógica.
    patterns = ( # Atribui resultado à variável Python patterns.
        r" ?// " + re.escape(LEGACY_MARKER) + r".*$", # Continua expressão ou bloco Python pertencente a função strip_annotation.
        r" ?/\* " + re.escape(LEGACY_MARKER) + r".*?\*/$", # Continua expressão ou bloco Python pertencente a função strip_annotation.
        r" ?<!-- " + re.escape(LEGACY_MARKER) + r".*? -->$", # Continua expressão ou bloco Python pertencente a função strip_annotation.
        r" ?-- " + re.escape(LEGACY_MARKER) + r".*$", # Continua expressão ou bloco Python pertencente a função strip_annotation.
        r" ?# " + re.escape(LEGACY_MARKER) + r".*$", # Continua expressão ou bloco Python pertencente a função strip_annotation.
    ) # Continua expressão ou bloco Python pertencente a função strip_annotation.
    result = line.rstrip("\r\n") # Atribui resultado à variável Python result.
    for pattern in patterns: # Inicia laço Python para percorrer dados ou repetir enquanto houver condição.
        result = re.sub(pattern, "", result) # Atribui resultado à variável Python result.
    return result # Entrega resultado ou encerra a função Python.


def is_comment_line(line: str, language: str) -> bool: # Declara função Python is_comment_line, com seus argumentos e lógica.
    stripped = line.lstrip() # Atribui resultado à variável Python stripped.
    if language in ("PHP", "JavaScript", "JavaScript/CommonJS", "JavaScript/ESM", # Avalia uma condição para decidir se o bloco Python seguinte será executado.
                    "TypeScript", "TypeScript/JSX", "CSS"): # Continua expressão ou bloco Python pertencente a função is_comment_line.
        return stripped.startswith(("//", "/*", "*", "*/")) # Entrega resultado ou encerra a função Python.
    if language in ("HTML", "SVG/XML", "XML"): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
        return stripped.startswith(("<!--", "<?xml")) # Entrega resultado ou encerra a função Python.
    if language == "SQL/MySQL": # Avalia uma condição para decidir se o bloco Python seguinte será executado.
        return stripped.startswith(("--", "/*", "*", "*/")) # Entrega resultado ou encerra a função Python.
    if language in ("YAML", "Shell", "Python", "dotenv", "Apache/.htaccess", # Avalia uma condição para decidir se o bloco Python seguinte será executado.
                    "Dockerfile", "Makefile"): # Continua expressão ou bloco Python pertencente a função is_comment_line.
        return stripped.startswith("#") # Entrega resultado ou encerra a função Python.
    return False # Entrega resultado ou encerra a função Python.


def php_line_state(line: str, quote: str | None) -> tuple[str | None, bool]: # Declara função Python php_line_state, com seus argumentos e lógica.
    """Detecta fechamento PHP fora de literais para não confundir XML/URLs.""" # Inicia ou encerra bloco de texto/documentação literal Python.
    index = 0 # Atribui resultado à variável Python index.
    while index < len(line): # Inicia laço Python para percorrer dados ou repetir enquanto houver condição.
        char = line[index] # Atribui resultado à variável Python char.
        if quote is not None: # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            if char == "\\": # Avalia uma condição para decidir se o bloco Python seguinte será executado.
                index += 2 # Continua expressão ou bloco Python pertencente a função php_line_state.
                continue # Controla a execução do laço ou define bloco intencionalmente vazio.
            if char == quote: # Avalia uma condição para decidir se o bloco Python seguinte será executado.
                quote = None # Atribui resultado à variável Python quote.
            index += 1 # Continua expressão ou bloco Python pertencente a função php_line_state.
            continue # Controla a execução do laço ou define bloco intencionalmente vazio.
        if line.startswith("//", index) or char == "#": # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            break # Controla a execução do laço ou define bloco intencionalmente vazio.
        if line.startswith("/*", index): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            break # Controla a execução do laço ou define bloco intencionalmente vazio.
        if char in ("'", '"'): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            quote = char # Atribui resultado à variável Python quote.
            index += 1 # Continua expressão ou bloco Python pertencente a função php_line_state.
            continue # Controla a execução do laço ou define bloco intencionalmente vazio.
        if line.startswith("?>", index): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            return quote, True # Entrega resultado ou encerra a função Python.
        index += 1 # Continua expressão ou bloco Python pertencente a função php_line_state.
    return quote, False # Entrega resultado ou encerra a função Python.


def has_inline_comment(line: str, language: str) -> bool: # Declara função Python has_inline_comment, com seus argumentos e lógica.
    """Ignora marcadores de comentário que aparecem dentro de strings.""" # Inicia ou encerra bloco de texto/documentação literal Python.
    markers = { # Atribui resultado à variável Python markers.
        "PHP": ("//", "#", "/*"), # Continua expressão ou bloco Python pertencente a função has_inline_comment.
        "JavaScript": ("//", "/*"), # Continua expressão ou bloco Python pertencente a função has_inline_comment.
        "JavaScript/CommonJS": ("//", "/*"), # Continua expressão ou bloco Python pertencente a função has_inline_comment.
        "JavaScript/ESM": ("//", "/*"), # Continua expressão ou bloco Python pertencente a função has_inline_comment.
        "TypeScript": ("//", "/*"), # Continua expressão ou bloco Python pertencente a função has_inline_comment.
        "TypeScript/JSX": ("//", "/*"), # Continua expressão ou bloco Python pertencente a função has_inline_comment.
        "CSS": ("/*",), # Continua expressão ou bloco Python pertencente a função has_inline_comment.
        "SQL/MySQL": ("--", "/*"), # Continua expressão ou bloco Python pertencente a função has_inline_comment.
        "HTML": ("<!--",), # Continua expressão ou bloco Python pertencente a função has_inline_comment.
        "SVG/XML": ("<!--",), # Continua expressão ou bloco Python pertencente a função has_inline_comment.
        "XML": ("<!--",), # Continua expressão ou bloco Python pertencente a função has_inline_comment.
        "YAML": ("#",), # Continua expressão ou bloco Python pertencente a função has_inline_comment.
        "Shell": ("#",), # Continua expressão ou bloco Python pertencente a função has_inline_comment.
        "Python": ("#",), # Continua expressão ou bloco Python pertencente a função has_inline_comment.
        "dotenv": ("#",), # Continua expressão ou bloco Python pertencente a função has_inline_comment.
        "Apache/.htaccess": ("#",), # Continua expressão ou bloco Python pertencente a função has_inline_comment.
        "Dockerfile": ("#",), # Continua expressão ou bloco Python pertencente a função has_inline_comment.
        "Makefile": ("#",), # Continua expressão ou bloco Python pertencente a função has_inline_comment.
    }.get(language, ()) # Continua expressão ou bloco Python pertencente a função has_inline_comment.
    quote: str | None = None # Atribui resultado à variável Python quote.
    index = 0 # Atribui resultado à variável Python index.
    while index < len(line): # Inicia laço Python para percorrer dados ou repetir enquanto houver condição.
        char = line[index] # Atribui resultado à variável Python char.
        if quote is not None: # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            if char == "\\": # Avalia uma condição para decidir se o bloco Python seguinte será executado.
                index += 2 # Continua expressão ou bloco Python pertencente a função has_inline_comment.
                continue # Controla a execução do laço ou define bloco intencionalmente vazio.
            if char == quote: # Avalia uma condição para decidir se o bloco Python seguinte será executado.
                quote = None # Atribui resultado à variável Python quote.
            index += 1 # Continua expressão ou bloco Python pertencente a função has_inline_comment.
            continue # Controla a execução do laço ou define bloco intencionalmente vazio.
        if char in ("'", '"', "`"): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            quote = char # Atribui resultado à variável Python quote.
            index += 1 # Continua expressão ou bloco Python pertencente a função has_inline_comment.
            continue # Controla a execução do laço ou define bloco intencionalmente vazio.
        if any(line.startswith(marker, index) for marker in markers): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            return True # Entrega resultado ou encerra a função Python.
        index += 1 # Continua expressão ou bloco Python pertencente a função has_inline_comment.
    return False # Entrega resultado ou encerra a função Python.


def has_explanation_suffix(line: str, language: str) -> bool: # Declara função Python has_explanation_suffix, com seus argumentos e lógica.
    """Recognize plain generated comments even on a line closing a multiline literal.

    This is only a conservative skip condition: it never removes or rewrites source
    text. A similar phrase in a literal therefore cannot change the program.
    """
    style = comment_for(language) # Atribui resultado à variável Python style.
    if style is None: # Avalia uma condição para decidir se o bloco Python seguinte será executado.
        return False # Entrega resultado ou encerra a função Python.
    prefix, suffix = style # Continua expressão ou bloco Python pertencente a função has_explanation_suffix.
    beginnings = ( # Atribui resultado à variável Python beginnings.
        "Abre", "Adiciona", "Ajusta", "Aplica", "Atribui", "Avalia", # Continua expressão ou bloco Python pertencente a função has_explanation_suffix.
        "Captura", "Completa", "Combina", "Continua", "Controla", "Converte", # Continua expressão ou bloco Python pertencente a função has_explanation_suffix.
        "Cria", "Declara", "Define", "Entrega", "Encerra", "Escreve", # Continua expressão ou bloco Python pertencente a função has_explanation_suffix.
        "Especifica", "Executa", "Fecha", "Finaliza", "Habilita", "Importa", # Continua expressão ou bloco Python pertencente a função has_explanation_suffix.
        "Inclui", "Inicia", "Insere", "Interage", "Interrompe", "Invoca", # Continua expressão ou bloco Python pertencente a função has_explanation_suffix.
        "Lança", "Lê", "Mantém", "Organiza", "Participa", "Produz", # Continua expressão ou bloco Python pertencente a função has_explanation_suffix.
        "Registra", "Restringe", "Retorna", "Seleciona", "Verifica", "Vincula", # Continua expressão ou bloco Python pertencente a função has_explanation_suffix.
        "Comentário", "Linha em branco", "Regra Git", # Continua expressão ou bloco Python pertencente a função has_explanation_suffix.
    ) # Continua expressão ou bloco Python pertencente a função has_explanation_suffix.
    pattern = r" " + re.escape(prefix) + "(?:" + "|".join(map(re.escape, beginnings)) + r")\b.*\." + re.escape(suffix) + r"$" # Atribui resultado à variável Python pattern.
    return re.search(pattern, line) is not None # Entrega resultado ou encerra a função Python.


def python_source_regions(source: str) -> tuple[set[int], dict[int, int]]: # Declara função Python python_source_regions, com seus argumentos e lógica.
    tokens = tokenize.generate_tokens(io.StringIO(source).readline) # Atribui resultado à variável Python tokens.
    lines: set[int] = set() # Atribui resultado à variável Python lines.
    annotations: dict[int, int] = {} # Atribui resultado à variável Python annotations.
    fstring_starts: list[int] = [] # Atribui resultado à variável Python fstring_starts.
    for token in tokens: # Inicia laço Python para percorrer dados ou repetir enquanto houver condição.
        if token.type == tokenize.STRING and token.start[0] != token.end[0]: # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            lines.update(range(token.start[0], token.end[0] + 1)) # Continua expressão ou bloco Python pertencente a função python_source_regions.
        elif token.type == getattr(tokenize, "FSTRING_START", -1): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            fstring_starts.append(token.start[0]) # Continua expressão ou bloco Python pertencente a função python_source_regions.
        elif token.type == getattr(tokenize, "FSTRING_END", -1) and fstring_starts: # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            start = fstring_starts.pop() # Atribui resultado à variável Python start.
            if start != token.end[0]: # Avalia uma condição para decidir se o bloco Python seguinte será executado.
                lines.update(range(start, token.end[0] + 1)) # Continua expressão ou bloco Python pertencente a função python_source_regions.
        elif token.type == tokenize.COMMENT and token.string.startswith("# " + LEGACY_MARKER): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            annotations[token.start[0]] = token.start[1] # Continua expressão ou bloco Python pertencente a função python_source_regions.
    return lines, annotations # Entrega resultado ou encerra a função Python.


def annotate_source(path: Path, source: str) -> tuple[str, int, int]: # Declara função Python annotate_source, com seus argumentos e lógica.
    """Adiciona explicações como comentários, sem tocar em linhas de dados.""" # Inicia ou encerra bloco de texto/documentação literal Python.
    language = lang_of(path) # Atribui resultado à variável Python language.
    base_style = comment_for(language) # Atribui resultado à variável Python base_style.
    if base_style is None: # Avalia uma condição para decidir se o bloco Python seguinte será executado.
        return source, 0, 0 # Entrega resultado ou encerra a função Python.

    original_lines = source.splitlines(keepends=True) # Atribui resultado à variável Python original_lines.
    output: list[str] = [] # Atribui resultado à variável Python output.
    previous = "trecho principal" # Atribui resultado à variável Python previous.
    mode = language # Atribui resultado à variável Python mode.
    in_php = False # Atribui resultado à variável Python in_php.
    in_script = False # Atribui resultado à variável Python in_script.
    in_style = False # Atribui resultado à variável Python in_style.
    in_css_comment = False # Atribui resultado à variável Python in_css_comment.
    in_rcdata = "" # Atribui resultado à variável Python in_rcdata.
    in_tag = False # Atribui resultado à variável Python in_tag.
    in_template = False # Atribui resultado à variável Python in_template.
    python_string_lines, python_annotations = python_source_regions(source) if language == "Python" else (set(), {}) # Continua expressão ou bloco Python pertencente a função annotate_source.
    php_quote: str | None = None # Atribui resultado à variável Python php_quote.
    in_heredoc = "" # Atribui resultado à variável Python in_heredoc.
    yaml_shell_block = False # Atribui resultado à variável Python yaml_shell_block.
    yaml_block_indent: int | None = None # Atribui resultado à variável Python yaml_block_indent.
    added = 0 # Atribui resultado à variável Python added.
    skipped = 0 # Atribui resultado à variável Python skipped.

    for line_number, raw in enumerate(original_lines, 1): # Inicia laço Python para percorrer dados ou repetir enquanto houver condição.
        if line_number in python_string_lines: # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            column = python_annotations.get(line_number) # Atribui resultado à variável Python column.
            if column is not None: # Avalia uma condição para decidir se o bloco Python seguinte será executado.
                raw = raw[:column] + raw[column:].replace(LEGACY_MARKER + " ", "", 1) # Atribui resultado à variável Python raw.
            output.append(raw) # Continua expressão ou bloco Python pertencente a função annotate_source.
            skipped += 1 # Continua expressão ou bloco Python pertencente a função annotate_source.
            continue # Controla a execução do laço ou define bloco intencionalmente vazio.
        ending = "\r\n" if raw.endswith("\r\n") else "\n" if raw.endswith("\n") else "" # Atribui resultado à variável Python ending.
        if language == "Python": # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            annotation_column = python_annotations.get(line_number) # Atribui resultado à variável Python annotation_column.
            content = raw[:annotation_column].rstrip() if annotation_column is not None else raw # Atribui resultado à variável Python content.
        else: # Define o caminho alternativo de uma condição anterior.
            content = strip_annotation(raw) # Atribui resultado à variável Python content.
        line = content.rstrip("\r\n") # Atribui resultado à variável Python line.
        stripped = line.strip() # Atribui resultado à variável Python stripped.
        # Remove only legacy labels in the old comment suffix. Preserve literal
        # text and existing explanations, including standalone/duplicate comments.
        had_legacy = content.rstrip("\r\n") != raw.rstrip("\r\n") # Atribui resultado à variável Python had_legacy.
        if had_legacy: # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            column = annotation_column if language == "Python" else len(content) # Atribui resultado à variável Python column.
            raw = raw[:column] + raw[column:].replace(LEGACY_MARKER + " ", "") # Atribui resultado à variável Python raw.
        if not stripped: # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            output.append(raw) # Continua expressão ou bloco Python pertencente a função has_explanation_suffix.
            continue # Controla a execução do laço ou define bloco intencionalmente vazio.

        if path.suffix.lower() in (".html", ".htm", ".svg", ".xml"): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            if in_rcdata: # Avalia uma condição para decidir se o bloco Python seguinte será executado.
                if re.search(r"</\s*" + re.escape(in_rcdata) + r"\s*>", line, re.I): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
                    in_rcdata = "" # Atribui resultado à variável Python in_rcdata.
                output.append(raw) # Continua expressão ou bloco Python pertencente a função annotate_source.
                skipped += 1 # Continua expressão ou bloco Python pertencente a função annotate_source.
                continue # Controla a execução do laço ou define bloco intencionalmente vazio.
            if in_script and re.search(r"</\s*script\s*>", line, re.I): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
                in_script = False # Atribui resultado à variável Python in_script.
                output.append(raw) # Continua expressão ou bloco Python pertencente a função annotate_source.
                skipped += 1 # Continua expressão ou bloco Python pertencente a função annotate_source.
                continue # Controla a execução do laço ou define bloco intencionalmente vazio.
            if in_style and re.search(r"</\s*style\s*>", line, re.I): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
                in_style = False # Atribui resultado à variável Python in_style.
                output.append(raw) # Continua expressão ou bloco Python pertencente a função annotate_source.
                skipped += 1 # Continua expressão ou bloco Python pertencente a função annotate_source.
                continue # Controla a execução do laço ou define bloco intencionalmente vazio.
            if in_script: # Avalia uma condição para decidir se o bloco Python seguinte será executado.
                mode = "JavaScript" # Atribui resultado à variável Python mode.
            elif in_style: # Avalia uma condição para decidir se o bloco Python seguinte será executado.
                mode = "CSS" # Atribui resultado à variável Python mode.
            else: # Define o caminho alternativo de uma condição anterior.
                mode = language # Atribui resultado à variável Python mode.
                if in_tag: # Avalia uma condição para decidir se o bloco Python seguinte será executado.
                    in_tag = ">" not in line # Atribui resultado à variável Python in_tag.
                    output.append(raw) # Continua expressão ou bloco Python pertencente a função annotate_source.
                    skipped += 1 # Continua expressão ou bloco Python pertencente a função annotate_source.
                    continue # Controla a execução do laço ou define bloco intencionalmente vazio.
                if re.search(r"<\s*script\b", line, re.I) and not re.search(r"</\s*script\s*>", line, re.I): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
                    in_script = True # Atribui resultado à variável Python in_script.
                    output.append(raw) # Continua expressão ou bloco Python pertencente a função annotate_source.
                    skipped += 1 # Continua expressão ou bloco Python pertencente a função annotate_source.
                    continue # Controla a execução do laço ou define bloco intencionalmente vazio.
                if re.search(r"<\s*style\b", line, re.I) and not re.search(r"</\s*style\s*>", line, re.I): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
                    in_style = True # Atribui resultado à variável Python in_style.
                    output.append(raw) # Continua expressão ou bloco Python pertencente a função annotate_source.
                    skipped += 1 # Continua expressão ou bloco Python pertencente a função annotate_source.
                    continue # Controla a execução do laço ou define bloco intencionalmente vazio.
                rcdata = re.search(r"<\s*(title|textarea)\b", line, re.I) # Atribui resultado à variável Python rcdata.
                if rcdata and not re.search(r"</\s*" + rcdata.group(1) + r"\s*>", line, re.I): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
                    in_rcdata = rcdata.group(1) # Atribui resultado à variável Python in_rcdata.
                    output.append(raw) # Continua expressão ou bloco Python pertencente a função annotate_source.
                    skipped += 1 # Continua expressão ou bloco Python pertencente a função annotate_source.
                    continue # Controla a execução do laço ou define bloco intencionalmente vazio.
                if re.search(r"<\s*[A-Za-z][^>]*$", line) and not line.rstrip().endswith("/>"): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
                    in_tag = True # Atribui resultado à variável Python in_tag.
                    output.append(raw) # Continua expressão ou bloco Python pertencente a função annotate_source.
                    skipped += 1 # Continua expressão ou bloco Python pertencente a função annotate_source.
                    continue # Controla a execução do laço ou define bloco intencionalmente vazio.

        elif path.suffix.lower() == ".php": # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            if re.match(r"^\s*<\?(?:php|=)", line): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
                in_php = True # Atribui resultado à variável Python in_php.
            mode = "PHP" if in_php else "HTML" # Atribui resultado à variável Python mode.
            if mode == "PHP" and not in_heredoc: # Avalia uma condição para decidir se o bloco Python seguinte será executado.
                php_quote, has_php_close = php_line_state(line, php_quote) # Continua expressão ou bloco Python pertencente a função annotate_source.
            else: # Define o caminho alternativo de uma condição anterior.
                has_php_close = False # Atribui resultado à variável Python has_php_close.
            if has_php_close: # Avalia uma condição para decidir se o bloco Python seguinte será executado.
                in_php = False # Atribui resultado à variável Python in_php.
                php_quote = None # Atribui resultado à variável Python php_quote.
                output.append(raw) # Continua expressão ou bloco Python pertencente a função annotate_source.
                skipped += 1 # Continua expressão ou bloco Python pertencente a função annotate_source.
                continue # Controla a execução do laço ou define bloco intencionalmente vazio.
            if mode == "HTML": # Avalia uma condição para decidir se o bloco Python seguinte será executado.
                # O delimitador ?> e comparações PHP não fecham uma tag HTML.
                markup_line = re.sub(r"<\?(?:php\b|=).*?\?>", "", line, flags=re.I) # Atribui resultado à variável Python markup_line.
                markup_line = re.sub(r"""("[^"]*"|'[^']*')""", "", markup_line) # Atribui resultado à variável Python markup_line.
                if in_rcdata: # Avalia uma condição para decidir se o bloco Python seguinte será executado.
                    if re.search(r"</\s*" + re.escape(in_rcdata) + r"\s*>", line, re.I): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
                        in_rcdata = "" # Atribui resultado à variável Python in_rcdata.
                    output.append(raw) # Continua expressão ou bloco Python pertencente a função annotate_source.
                    skipped += 1 # Continua expressão ou bloco Python pertencente a função annotate_source.
                    continue # Controla a execução do laço ou define bloco intencionalmente vazio.
                if in_script and re.search(r"</\s*script\s*>", line, re.I): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
                    in_script = False # Atribui resultado à variável Python in_script.
                    output.append(raw) # Continua expressão ou bloco Python pertencente a função annotate_source.
                    skipped += 1 # Continua expressão ou bloco Python pertencente a função annotate_source.
                    continue # Controla a execução do laço ou define bloco intencionalmente vazio.
                if in_style and re.search(r"</\s*style\s*>", line, re.I): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
                    in_style = False # Atribui resultado à variável Python in_style.
                    output.append(raw) # Continua expressão ou bloco Python pertencente a função annotate_source.
                    skipped += 1 # Continua expressão ou bloco Python pertencente a função annotate_source.
                    continue # Controla a execução do laço ou define bloco intencionalmente vazio.
                if in_script: # Avalia uma condição para decidir se o bloco Python seguinte será executado.
                    mode = "JavaScript" # Atribui resultado à variável Python mode.
                elif in_style: # Avalia uma condição para decidir se o bloco Python seguinte será executado.
                    mode = "CSS" # Atribui resultado à variável Python mode.
                elif in_tag: # Avalia uma condição para decidir se o bloco Python seguinte será executado.
                    in_tag = ">" not in markup_line # Atribui resultado à variável Python in_tag.
                    output.append(raw) # Continua expressão ou bloco Python pertencente a função annotate_source.
                    skipped += 1 # Continua expressão ou bloco Python pertencente a função annotate_source.
                    continue # Controla a execução do laço ou define bloco intencionalmente vazio.
                elif re.search(r"<\s*script\b", line, re.I) and not re.search(r"</\s*script\s*>", line, re.I): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
                    in_script = True # Atribui resultado à variável Python in_script.
                    output.append(raw) # Continua expressão ou bloco Python pertencente a função annotate_source.
                    skipped += 1 # Continua expressão ou bloco Python pertencente a função annotate_source.
                    continue # Controla a execução do laço ou define bloco intencionalmente vazio.
                elif re.search(r"<\s*style\b", line, re.I) and not re.search(r"</\s*style\s*>", line, re.I): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
                    in_style = True # Atribui resultado à variável Python in_style.
                    output.append(raw) # Continua expressão ou bloco Python pertencente a função annotate_source.
                    skipped += 1 # Continua expressão ou bloco Python pertencente a função annotate_source.
                    continue # Controla a execução do laço ou define bloco intencionalmente vazio.
                else: # Define o caminho alternativo de uma condição anterior.
                    rcdata = re.search(r"<\s*(title|textarea)\b", line, re.I) # Atribui resultado à variável Python rcdata.
                    if rcdata and not re.search(r"</\s*" + rcdata.group(1) + r"\s*>", line, re.I): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
                        in_rcdata = rcdata.group(1) # Atribui resultado à variável Python in_rcdata.
                        output.append(raw) # Continua expressão ou bloco Python pertencente a função annotate_source.
                        skipped += 1 # Continua expressão ou bloco Python pertencente a função annotate_source.
                        continue # Controla a execução do laço ou define bloco intencionalmente vazio.
                    if re.search(r"<\s*[A-Za-z][^>]*$", markup_line) and not line.rstrip().endswith("/>"): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
                        in_tag = True # Atribui resultado à variável Python in_tag.
                        output.append(raw) # Continua expressão ou bloco Python pertencente a função annotate_source.
                        skipped += 1 # Continua expressão ou bloco Python pertencente a função annotate_source.
                        continue # Controla a execução do laço ou define bloco intencionalmente vazio.

        elif path.suffix.lower() in (".yml", ".yaml"): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            indent = len(line) - len(line.lstrip()) # Atribui resultado à variável Python indent.
            if yaml_block_indent is not None and indent <= yaml_block_indent: # Avalia uma condição para decidir se o bloco Python seguinte será executado.
                yaml_block_indent = None # Atribui resultado à variável Python yaml_block_indent.
                yaml_shell_block = False # Atribui resultado à variável Python yaml_shell_block.
            if yaml_block_indent is not None: # Avalia uma condição para decidir se o bloco Python seguinte será executado.
                if yaml_shell_block and not line.rstrip().endswith("\\"): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
                    mode = "Shell" # Atribui resultado à variável Python mode.
                else: # Define o caminho alternativo de uma condição anterior.
                    output.append(raw) # Continua expressão ou bloco Python pertencente a função annotate_source.
                    skipped += 1 # Continua expressão ou bloco Python pertencente a função annotate_source.
                    continue # Controla a execução do laço ou define bloco intencionalmente vazio.
            else: # Define o caminho alternativo de uma condição anterior.
                block = re.match(r"^(\s*[^#].*?:)\s*[|>][+-]?\s*(?:#.*)?$", line) # Atribui resultado à variável Python block.
                if block: # Avalia uma condição para decidir se o bloco Python seguinte será executado.
                    yaml_block_indent = len(block.group(1)) - len(block.group(1).lstrip()) # Atribui resultado à variável Python yaml_block_indent.
                    yaml_shell_block = bool(re.search(r"\brun\s*:", block.group(1))) # Atribui resultado à variável Python yaml_shell_block.
                mode = "YAML" # Atribui resultado à variável Python mode.

        if mode == "CSS": # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            started_in_comment = in_css_comment # Atribui resultado à variável Python started_in_comment.
            position = 0 # Atribui resultado à variável Python position.
            while position < len(line): # Inicia laço Python para percorrer dados ou repetir enquanto houver condição.
                if in_css_comment: # Avalia uma condição para decidir se o bloco Python seguinte será executado.
                    closing = line.find("*/", position) # Atribui resultado à variável Python closing.
                    if closing < 0: # Avalia uma condição para decidir se o bloco Python seguinte será executado.
                        break # Controla a execução do laço ou define bloco intencionalmente vazio.
                    in_css_comment = False # Atribui resultado à variável Python in_css_comment.
                    position = closing + 2 # Atribui resultado à variável Python position.
                    continue # Controla a execução do laço ou define bloco intencionalmente vazio.
                token = re.search(r""" "(?:\\.|[^"\\])*"|'(?:\\.|[^'\\])*'|/\* """.strip(), line[position:]) # Atribui resultado à variável Python token.
                if token is None: # Avalia uma condição para decidir se o bloco Python seguinte será executado.
                    break # Controla a execução do laço ou define bloco intencionalmente vazio.
                position += token.end() # Continua expressão ou bloco Python pertencente a função annotate_source.
                if token.group() == "/*": # Avalia uma condição para decidir se o bloco Python seguinte será executado.
                    in_css_comment = True # Atribui resultado à variável Python in_css_comment.
            if started_in_comment or in_css_comment: # Avalia uma condição para decidir se o bloco Python seguinte será executado.
                output.append(raw) # Continua expressão ou bloco Python pertencente a função annotate_source.
                skipped += 1 # Continua expressão ou bloco Python pertencente a função annotate_source.
                continue # Controla a execução do laço ou define bloco intencionalmente vazio.

        style = comment_for(mode) # Atribui resultado à variável Python style.
        if style is None: # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            output.append(raw) # Continua expressão ou bloco Python pertencente a função annotate_source.
            skipped += 1 # Continua expressão ou bloco Python pertencente a função annotate_source.
            continue # Controla a execução do laço ou define bloco intencionalmente vazio.

        # Literal bodies and continued strings are data, not source statements.
        if in_heredoc: # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            if stripped == in_heredoc or stripped == in_heredoc + ";": # Avalia uma condição para decidir se o bloco Python seguinte será executado.
                in_heredoc = "" # Atribui resultado à variável Python in_heredoc.
            output.append(raw) # Continua expressão ou bloco Python pertencente a função annotate_source.
            skipped += 1 # Continua expressão ou bloco Python pertencente a função annotate_source.
            continue # Controla a execução do laço ou define bloco intencionalmente vazio.
        if php_quote is not None: # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            output.append(raw) # Continua expressão ou bloco Python pertencente a função annotate_source.
            skipped += 1 # Continua expressão ou bloco Python pertencente a função annotate_source.
            continue # Controla a execução do laço ou define bloco intencionalmente vazio.
        if mode in ("JavaScript", "JavaScript/CommonJS", "JavaScript/ESM", # Avalia uma condição para decidir se o bloco Python seguinte será executado.
                    "TypeScript", "TypeScript/JSX"): # Continua expressão ou bloco Python pertencente a função annotate_source.
            tick_count = len(re.findall(r"(?<!\\)`", line)) # Atribui resultado à variável Python tick_count.
            if in_template: # Avalia uma condição para decidir se o bloco Python seguinte será executado.
                if tick_count: # Avalia uma condição para decidir se o bloco Python seguinte será executado.
                    in_template = False # Atribui resultado à variável Python in_template.
                output.append(raw) # Continua expressão ou bloco Python pertencente a função annotate_source.
                skipped += 1 # Continua expressão ou bloco Python pertencente a função annotate_source.
                continue # Controla a execução do laço ou define bloco intencionalmente vazio.
            if tick_count % 2: # Avalia uma condição para decidir se o bloco Python seguinte será executado.
                in_template = True # Atribui resultado à variável Python in_template.
                output.append(raw) # Continua expressão ou bloco Python pertencente a função annotate_source.
                skipped += 1 # Continua expressão ou bloco Python pertencente a função annotate_source.
                continue # Controla a execução do laço ou define bloco intencionalmente vazio.
        if mode == "PHP" and "<<<" in line: # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            heredoc = re.search(r"<<<\s*['\"]?([A-Za-z_][A-Za-z0-9_]*)", line) # Atribui resultado à variável Python heredoc.
            if heredoc and not re.search(r"\b" + re.escape(heredoc.group(1)) + r"\b", line[heredoc.end():]): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
                in_heredoc = heredoc.group(1) # Atribui resultado à variável Python in_heredoc.
                output.append(raw) # Continua expressão ou bloco Python pertencente a função annotate_source.
                skipped += 1 # Continua expressão ou bloco Python pertencente a função annotate_source.
                continue # Controla a execução do laço ou define bloco intencionalmente vazio.

        if had_legacy: # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            output.append(raw) # Continua expressão ou bloco Python pertencente a função has_explanation_suffix.
            skipped += 1 # Continua expressão ou bloco Python pertencente a função has_explanation_suffix.
            continue # Controla a execução do laço ou define bloco intencionalmente vazio.
        if is_comment_line(line, mode): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            output.append(raw) # Continua expressão ou bloco Python pertencente a função annotate_source.
            skipped += 1 # Continua expressão ou bloco Python pertencente a função annotate_source.
            continue # Controla a execução do laço ou define bloco intencionalmente vazio.
        if mode == "Shell" and line.rstrip().endswith("\\"): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            output.append(raw) # Continua expressão ou bloco Python pertencente a função annotate_source.
            skipped += 1 # Continua expressão ou bloco Python pertencente a função annotate_source.
            continue # Controla a execução do laço ou define bloco intencionalmente vazio.
        if mode == "Python" and line.rstrip().endswith("\\"): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            output.append(raw) # Continua expressão ou bloco Python pertencente a função annotate_source.
            skipped += 1 # Continua expressão ou bloco Python pertencente a função annotate_source.
            continue # Controla a execução do laço ou define bloco intencionalmente vazio.
        if has_inline_comment(line, mode) or has_explanation_suffix(line, mode): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            output.append(raw) # Continua expressão ou bloco Python pertencente a função annotate_source.
            skipped += 1 # Continua expressão ou bloco Python pertencente a função annotate_source.
            continue # Controla a execução do laço ou define bloco intencionalmente vazio.
        if mode == "PHP" and re.match(r"^\s*<\?(?:php)?\s*\??\s*$", line): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            description, previous = line_explanation(line, mode, previous) # Continua expressão ou bloco Python pertencente a função annotate_source.
            opening = "// " + description # Atribui resultado à variável Python opening.
            output.append(line + " " + opening + ending) # Continua expressão ou bloco Python pertencente a função annotate_source.
            added += 1 # Continua expressão ou bloco Python pertencente a função annotate_source.
            continue # Controla a execução do laço ou define bloco intencionalmente vazio.
        if mode in ("HTML", "SVG/XML", "XML") and re.match(r"^\s*<\?xml\b", line): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            output.append(raw) # Continua expressão ou bloco Python pertencente a função annotate_source.
            skipped += 1 # Continua expressão ou bloco Python pertencente a função annotate_source.
            continue # Controla a execução do laço ou define bloco intencionalmente vazio.
        if mode == "Python" and (line.startswith("#!") or re.match(r"^\s*#.*coding[:=]", line)): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            output.append(raw) # Continua expressão ou bloco Python pertencente a função annotate_source.
            skipped += 1 # Continua expressão ou bloco Python pertencente a função annotate_source.
            continue # Controla a execução do laço ou define bloco intencionalmente vazio.

        description, previous = line_explanation(line, mode, previous) # Continua expressão ou bloco Python pertencente a função annotate_source.
        prefix, suffix = style # Continua expressão ou bloco Python pertencente a função annotate_source.
        annotated = line + " " + prefix + description + suffix # Atribui resultado à variável Python annotated.
        output.append(annotated + ending) # Continua expressão ou bloco Python pertencente a função annotate_source.
        added += 1 # Continua expressão ou bloco Python pertencente a função annotate_source.

    return "".join(output), added, skipped # Entrega resultado ou encerra a função Python.


def run() -> int: # Declara função Python run, com seus argumentos e lógica.
    parser = argparse.ArgumentParser(description=__doc__) # Atribui resultado à variável Python parser.
    mode = parser.add_mutually_exclusive_group(required=True) # Atribui resultado à variável Python mode.
    mode.add_argument("--write", action="store_true") # Continua expressão ou bloco Python pertencente a função run.
    mode.add_argument("--check", action="store_true") # Continua expressão ou bloco Python pertencente a função run.
    mode.add_argument("--stats", action="store_true") # Continua expressão ou bloco Python pertencente a função run.
    options = parser.parse_args() # Atribui resultado à variável Python options.
    files = source_paths() # Atribui resultado à variável Python files.
    total_added = 0 # Atribui resultado à variável Python total_added.
    total_skipped = 0 # Atribui resultado à variável Python total_skipped.
    stale: list[Path] = [] # Atribui resultado à variável Python stale.
    for path in files: # Inicia laço Python para percorrer dados ou repetir enquanto houver condição.
        absolute = ROOT / path # Atribui resultado à variável Python absolute.
        try: # Inicia bloco Python que pode gerar uma exceção.
            source = absolute.read_text(encoding="utf-8-sig") # Atribui resultado à variável Python source.
        except UnicodeDecodeError as exc: # Captura exceção para tratamento de falhas do bloco anterior.
            raise RuntimeError("Arquivo de código sem UTF-8: " + str(path)) from exc # Lança uma exceção Python para sinalizar situação inválida.
        updated, added, skipped = annotate_source(path, source) # Continua expressão ou bloco Python pertencente a função run.
        total_added += added # Continua expressão ou bloco Python pertencente a função run.
        total_skipped += skipped # Continua expressão ou bloco Python pertencente a função run.
        if updated != source: # Avalia uma condição para decidir se o bloco Python seguinte será executado.
            if options.write: # Avalia uma condição para decidir se o bloco Python seguinte será executado.
                absolute.write_text(updated, encoding="utf-8", newline="") # Continua expressão ou bloco Python pertencente a função run.
            else: # Define o caminho alternativo de uma condição anterior.
                stale.append(path) # Continua expressão ou bloco Python pertencente a função run.
    # Search all tracked text, including documentation excluded from automatic annotation.
    legacy = subprocess.run( # Atribui resultado à variável Python legacy.
        ["git", "grep", "-I", "-l", "-i", "-E", r"Explica(ção|ções)[[:space:]]+" + "DevIN"], # Continua expressão ou bloco Python pertencente a função has_explanation_suffix.
        cwd=ROOT, capture_output=True, text=True, # Atribui resultado à variável Python cwd.
    ) # Continua expressão ou bloco Python pertencente a função has_explanation_suffix.
    if legacy.returncode not in (0, 1): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
        raise RuntimeError("Não foi possível verificar os rótulos antigos.") # Lança uma exceção Python para sinalizar situação inválida.
    legacy_paths = legacy.stdout.splitlines() # Atribui resultado à variável Python legacy_paths.
    for path in legacy_paths[:25]: # Inicia laço Python para percorrer dados ou repetir enquanto houver condição.
        print("Rótulo antigo encontrado: " + path, file=sys.stderr) # Escreve informação na saída do terminal Python.
    print(json.dumps({ # Escreve informação na saída do terminal Python.
        "source_files": len(files), # Continua expressão ou bloco Python pertencente a função run.
        "annotated_lines": total_added, # Continua expressão ou bloco Python pertencente a função run.
        "skipped_lines": total_skipped, # Continua expressão ou bloco Python pertencente a função run.
        "files_needing_annotations": len(stale), # Continua expressão ou bloco Python pertencente a função has_explanation_suffix.
        "files_with_legacy_labels": len(legacy_paths), # Continua expressão ou bloco Python pertencente a função run.
        "mode": "write" if options.write else "check" if options.check else "stats" # Continua expressão ou bloco Python pertencente a função run.
    }, ensure_ascii=False)) # Continua expressão ou bloco Python pertencente a função run.
    if options.check and (stale or legacy_paths): # Avalia uma condição para decidir se o bloco Python seguinte será executado.
        for path in stale[:25]: # Inicia laço Python para percorrer dados ou repetir enquanto houver condição.
            print("Explicações ausentes/desatualizadas: " + path.as_posix(), file=sys.stderr) # Escreve informação na saída do terminal Python.
        return 1 # Entrega resultado ou encerra a função Python.
    return 0 # Entrega resultado ou encerra a função Python.


if __name__ == "__main__": # Avalia uma condição para decidir se o bloco Python seguinte será executado.
    sys.exit(run()) # Continua expressão ou bloco Python pertencente a função run.
