"""Verifica explicações estruturais, cobertura e ausência de valores sensíveis.""" # Explicação DevIN: Inicia ou encerra bloco de texto/documentação literal Python.
from __future__ import annotations # Explicação DevIN: Importa módulo, nome ou função que será utilizado neste script Python.

import re # Explicação DevIN: Importa módulo, nome ou função que será utilizado neste script Python.
from html.parser import HTMLParser # Explicação DevIN: Importa módulo, nome ou função que será utilizado neste script Python.
import unittest # Explicação DevIN: Importa módulo, nome ou função que será utilizado neste script Python.
from pathlib import Path # Explicação DevIN: Importa módulo, nome ou função que será utilizado neste script Python.

from scripts.line_explanations import ( # Explicação DevIN: Importa módulo, nome ou função que será utilizado neste script Python.
    LEGACY_MARKER, # Explicação DevIN: Executa parte de uma expressão, chamada ou configuração Python.
    NON_COMMENTABLE_NAMES, # Explicação DevIN: Executa parte de uma expressão, chamada ou configuração Python.
    NON_COMMENTABLE_SUFFIXES, # Explicação DevIN: Executa parte de uma expressão, chamada ou configuração Python.
    annotate_source, # Explicação DevIN: Executa parte de uma expressão, chamada ou configuração Python.
    has_inline_comment, # Explicação DevIN: Executa parte de uma expressão, chamada ou configuração Python.
    line_explanation, # Explicação DevIN: Executa parte de uma expressão, chamada ou configuração Python.
    php_line_state, # Explicação DevIN: Executa parte de uma expressão, chamada ou configuração Python.
    source_paths, # Explicação DevIN: Executa parte de uma expressão, chamada ou configuração Python.
) # Explicação DevIN: Executa parte de uma expressão, chamada ou configuração Python.


class LineExplanationsTest(unittest.TestCase): # Explicação DevIN: Declara classe Python LineExplanationsTest.
    def test_php_structures_are_classified(self) -> None: # Explicação DevIN: Declara função Python test_php_structures_are_classified, com seus argumentos e lógica.
        result, _ = line_explanation("function csrfToken(): string {", "PHP", "trecho principal") # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_php_structures_are_classified.
        self.assertIn("csrfToken", result) # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_php_structures_are_classified.
        result, _ = line_explanation("if ($id < 1) {", "PHP", "trecho principal") # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_php_structures_are_classified.
        self.assertIn("condicional", result) # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_php_structures_are_classified.
        result, _ = line_explanation("$stmt->execute();", "PHP", "função pesquisa") # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_php_structures_are_classified.
        self.assertIn("SQL", result) # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_php_structures_are_classified.

    def test_css_and_html_structures_are_classified(self) -> None: # Explicação DevIN: Declara função Python test_css_and_html_structures_are_classified, com seus argumentos e lógica.
        result, _ = line_explanation("display:flex;", "CSS", "bloco CSS") # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_css_and_html_structures_are_classified.
        self.assertIn("layout", result) # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_css_and_html_structures_are_classified.
        result, _ = line_explanation('<button aria-label="Enviar mensagem">', "HTML", "trecho principal") # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_css_and_html_structures_are_classified.
        self.assertIn("botão", result) # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_css_and_html_structures_are_classified.
        self.assertIn("acessibilidade", result) # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_css_and_html_structures_are_classified.

    def test_configuration_never_copies_api_keys(self) -> None: # Explicação DevIN: Declara função Python test_configuration_never_copies_api_keys, com seus argumentos e lógica.
        secret = "sk-or-v1-THIS_IS_A_SENTINEL_DO_NOT_COPY" # Explicação DevIN: Atribui resultado à variável Python secret.
        for line, language in [ # Explicação DevIN: Inicia laço Python para percorrer dados ou repetir enquanto houver condição.
            ("DEVIN_JARVIS_API_KEY=" + secret, "dotenv"), # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_configuration_never_copies_api_keys.
            ("DB_PASS=" + secret, "dotenv"), # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_configuration_never_copies_api_keys.
        ]: # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_configuration_never_copies_api_keys.
            explanation, _ = line_explanation(line, language, "trecho principal") # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_configuration_never_copies_api_keys.
            self.assertNotIn(secret, explanation) # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_configuration_never_copies_api_keys.
            self.assertIn("variável", explanation) # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_configuration_never_copies_api_keys.

    def test_comments_are_added_inside_source_and_are_idempotent(self) -> None: # Explicação DevIN: Declara função Python test_comments_are_added_inside_source_and_are_idempotent, com seus argumentos e lógica.
        path = Path("example.js") # Explicação DevIN: Atribui resultado à variável Python path.
        source = "const total = 2;\nreturn total;\n" # Explicação DevIN: Atribui resultado à variável Python source.
        once, added, _ = annotate_source(path, source) # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_comments_are_added_inside_source_and_are_idempotent.
        twice, added_again, _ = annotate_source(path, once) # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_comments_are_added_inside_source_and_are_idempotent.
        self.assertEqual(added, 2) # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_comments_are_added_inside_source_and_are_idempotent.
        self.assertEqual(added_again, 0) # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_comments_are_added_inside_source_and_are_idempotent.
        self.assertEqual(once, twice) # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_comments_are_added_inside_source_and_are_idempotent.
        self.assertNotIn(LEGACY_MARKER, once) # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_comments_are_added_inside_source_and_are_idempotent.
        self.assertIn("const total = 2; // Declara variável JavaScript total", once) # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_comments_are_added_inside_source_and_are_idempotent.

    def test_legacy_comments_keep_explanation_without_label(self) -> None:
        source = "const total = 2; // " + LEGACY_MARKER + " Guarda a quantidade.\n// Comentário manual.\n"
        result, _, _ = annotate_source(Path("example.js"), source)
        self.assertEqual(result, "const total = 2; // Guarda a quantidade.\n// Comentário manual.\n")
        self.assertEqual(annotate_source(Path("example.js"), result)[0], result)

    def test_plain_comments_on_multiline_literal_closures_are_idempotent(self) -> None:
        source = "<?php\n$value = \"first\nsecond\";\n"
        once, _, _ = annotate_source(Path("example.php"), source)
        self.assertEqual(annotate_source(Path("example.php"), once)[0], once)
        self.assertNotIn(LEGACY_MARKER, once)

    def test_standalone_and_duplicate_legacy_labels_are_removed(self) -> None:
        source = "/* " + LEGACY_MARKER + " Fecha o bloco. */ /* " + LEGACY_MARKER + " Fecha o bloco. */\n"
        result, _, _ = annotate_source(Path("example.css"), source)
        self.assertNotIn(LEGACY_MARKER, result)
        self.assertIn("/* Fecha o bloco. */", result)
        self.assertEqual(annotate_source(Path("example.css"), result)[0], result)

    def test_html_script_and_style_use_their_native_comment_syntax(self) -> None: # Explicação DevIN: Declara função Python test_html_script_and_style_use_their_native_comment_syntax, com seus argumentos e lógica.
        source = ( # Explicação DevIN: Atribui resultado à variável Python source.
            "<main>\n" # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_html_script_and_style_use_their_native_comment_syntax.
            "<script>\n" # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_html_script_and_style_use_their_native_comment_syntax.
            "const ready = true;\n" # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_html_script_and_style_use_their_native_comment_syntax.
            "</script>\n" # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_html_script_and_style_use_their_native_comment_syntax.
            "<style>\n" # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_html_script_and_style_use_their_native_comment_syntax.
            ".card {\n" # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_html_script_and_style_use_their_native_comment_syntax.
            "display: flex;\n" # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_html_script_and_style_use_their_native_comment_syntax.
            "}\n" # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_html_script_and_style_use_their_native_comment_syntax.
            "</style>\n" # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_html_script_and_style_use_their_native_comment_syntax.
            "</main>\n" # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_html_script_and_style_use_their_native_comment_syntax.
        ) # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_html_script_and_style_use_their_native_comment_syntax.
        result, _, _ = annotate_source(Path("page.html"), source) # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_html_script_and_style_use_their_native_comment_syntax.
        self.assertIn("const ready = true; // " , result) # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_html_script_and_style_use_their_native_comment_syntax.
        self.assertIn(".card { /* " , result) # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_html_script_and_style_use_their_native_comment_syntax.
        self.assertIn("<main> <!-- " , result) # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_html_script_and_style_use_their_native_comment_syntax.
        self.assertIn("<script>\n", result) # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_html_script_and_style_use_their_native_comment_syntax.
        self.assertNotIn("<script> <!-- " , result) # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_html_script_and_style_use_their_native_comment_syntax.

    def test_multiline_title_text_is_not_changed_by_html_comments(self) -> None: # Explicação DevIN: Declara função Python test_multiline_title_text_is_not_changed_by_html_comments, com seus argumentos e lógica.
        source = "<title>\nPage title\n</title>\n" # Explicação DevIN: Atribui resultado à variável Python source.
        result, _, skipped = annotate_source(Path("page.html"), source) # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_multiline_title_text_is_not_changed_by_html_comments.
        self.assertEqual(result, source) # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_multiline_title_text_is_not_changed_by_html_comments.
        self.assertEqual(skipped, 3) # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_multiline_title_text_is_not_changed_by_html_comments.

    def test_php_templates_switch_comment_syntax_at_php_boundaries(self) -> None: # Explicação DevIN: Declara função Python test_php_templates_switch_comment_syntax_at_php_boundaries, com seus argumentos e lógica.
        source = "<?php\n$ready = true;\n?>\n<div>Ready</div>\n" # Explicação DevIN: Atribui resultado à variável Python source.
        result, _, _ = annotate_source(Path("page.php"), source) # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_php_templates_switch_comment_syntax_at_php_boundaries.
        self.assertIn("$ready = true; // " , result) # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_php_templates_switch_comment_syntax_at_php_boundaries.
        self.assertIn("?>\n", result) # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_php_templates_switch_comment_syntax_at_php_boundaries.
        self.assertIn("<div>Ready</div> <!-- " , result) # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_php_templates_switch_comment_syntax_at_php_boundaries.

    def test_php_multiline_tag_ignores_php_closing_delimiter(self) -> None: # Explicação DevIN: Declara função Python test_php_multiline_tag_ignores_php_closing_delimiter, com seus argumentos e lógica.
        source = ( # Explicação DevIN: Atribui resultado à variável Python source.
            '<article class="report"\n' # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_php_multiline_tag_ignores_php_closing_delimiter.
            '    data-name="<?= h($name) ?>"\n' # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_php_multiline_tag_ignores_php_closing_delimiter.
            '    data-profile-report-card\n' # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_php_multiline_tag_ignores_php_closing_delimiter.
            '    data-decision="<?= $status > 1 ? 1 : 0 ?>">\n' # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_php_multiline_tag_ignores_php_closing_delimiter.
            '    <p>Denúncia</p>\n' # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_php_multiline_tag_ignores_php_closing_delimiter.
            '</article>\n' # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_php_multiline_tag_ignores_php_closing_delimiter.
        ) # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_php_multiline_tag_ignores_php_closing_delimiter.
        result, _, _ = annotate_source(Path("admin.php"), source) # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_php_multiline_tag_ignores_php_closing_delimiter.
        self.assertEqual(result.splitlines()[:4], source.splitlines()[:4]) # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_php_multiline_tag_ignores_php_closing_delimiter.
        self.assertEqual(annotate_source(Path("admin.php"), result)[0], result) # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_php_multiline_tag_ignores_php_closing_delimiter.

    def test_admin_report_card_attributes_are_not_rendered_as_text(self) -> None: # Explicação DevIN: Declara função Python test_admin_report_card_attributes_are_not_rendered_as_text, com seus argumentos e lógica.
        admin = (Path(__file__).resolve().parents[1] / "php/adm.php").read_text(encoding="utf-8") # Explicação DevIN: Atribui resultado à variável Python admin.
        start = admin.index('<article class="item-card report-card profile-report-card"') # Explicação DevIN: Atribui resultado à variável Python start.
        end = admin.index('<span class="card-avatar">', start) # Explicação DevIN: Atribui resultado à variável Python end.
        fragment = re.sub(r"<\?=.*?\?>", "test-value", admin[start:end], flags=re.S) # Explicação DevIN: Atribui resultado à variável Python fragment.
        class CardParser(HTMLParser): # Explicação DevIN: Declara classe Python CardParser.
            def __init__(self): # Explicação DevIN: Declara função Python __init__, com seus argumentos e lógica.
                super().__init__() # Explicação DevIN: Continua expressão ou bloco Python pertencente a função __init__.
                self.attributes = {} # Explicação DevIN: Continua expressão ou bloco Python pertencente a função __init__.
                self.data = [] # Explicação DevIN: Continua expressão ou bloco Python pertencente a função __init__.
            def handle_starttag(self, tag, attrs): # Explicação DevIN: Declara função Python handle_starttag, com seus argumentos e lógica.
                if tag == "article": # Explicação DevIN: Avalia uma condição para decidir se o bloco Python seguinte será executado.
                    self.attributes = dict(attrs) # Explicação DevIN: Continua expressão ou bloco Python pertencente a função handle_starttag.
            def handle_data(self, text): # Explicação DevIN: Declara função Python handle_data, com seus argumentos e lógica.
                self.data.append(text) # Explicação DevIN: Continua expressão ou bloco Python pertencente a função handle_data.
        parser = CardParser() # Explicação DevIN: Atribui resultado à variável Python parser.
        parser.feed(fragment) # Explicação DevIN: Continua expressão ou bloco Python pertencente a função handle_data.
        for field in ("data-profile-report-card", "data-report-id", "data-profile-report-reporter", "data-report-decision"): # Explicação DevIN: Inicia laço Python para percorrer dados ou repetir enquanto houver condição.
            self.assertIn(field, parser.attributes) # Explicação DevIN: Continua expressão ou bloco Python pertencente a função handle_data.
        self.assertEqual("".join(parser.data).strip(), "") # Explicação DevIN: Continua expressão ou bloco Python pertencente a função handle_data.
        self.assertFalse(any(name.startswith("<!--") for name in parser.attributes)) # Explicação DevIN: Continua expressão ou bloco Python pertencente a função handle_data.

    def test_php_template_starting_with_html_keeps_comments_invisible(self) -> None: # Explicação DevIN: Declara função Python test_php_template_starting_with_html_keeps_comments_invisible, com seus argumentos e lógica.
        source = "<footer>\n<p>Rodapé</p>\n<?= date('Y') ?>\n</footer>\n" # Explicação DevIN: Atribui resultado à variável Python source.
        result, _, _ = annotate_source(Path("footer.php"), source) # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_php_template_starting_with_html_keeps_comments_invisible.
        self.assertIn("<footer> <!-- " , result) # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_php_template_starting_with_html_keeps_comments_invisible.
        self.assertIn("<p>Rodapé</p> <!-- " , result) # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_php_template_starting_with_html_keeps_comments_invisible.
        self.assertNotIn("<footer> // " , result) # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_php_template_starting_with_html_keeps_comments_invisible.
        self.assertEqual(annotate_source(Path("footer.php"), result)[0], result) # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_php_template_starting_with_html_keeps_comments_invisible.

    def test_css_multiline_comments_are_not_closed_by_annotations(self) -> None: # Explicação DevIN: Declara função Python test_css_multiline_comments_are_not_closed_by_annotations, com seus argumentos e lógica.
        source = "/* Heading\n   Section title\n   ===== */\n.layout {\n  display: flex;\n}\n" # Explicação DevIN: Atribui resultado à variável Python source.
        result, _, _ = annotate_source(Path("example.css"), source) # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_css_multiline_comments_are_not_closed_by_annotations.
        self.assertIn("/* Heading\n   Section title\n   ===== */\n", result) # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_css_multiline_comments_are_not_closed_by_annotations.
        self.assertIn(".layout { /* " , result) # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_css_multiline_comments_are_not_closed_by_annotations.
        self.assertEqual(annotate_source(Path("example.css"), result)[0], result) # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_css_multiline_comments_are_not_closed_by_annotations.

    def test_css_comment_state_ignores_quotes_inside_comments_and_markers_in_strings(self) -> None: # Explicação DevIN: Declara função Python test_css_comment_state_ignores_quotes_inside_comments_and_markers_in_strings, com seus argumentos e lógica.
        source = '/* Header\n "unmatched quote\n */\n.x { content: "/*"; }\n.y { display: flex; }\n' # Explicação DevIN: Atribui resultado à variável Python source.
        result, _, _ = annotate_source(Path("example.css"), source) # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_css_comment_state_ignores_quotes_inside_comments_and_markers_in_strings.
        self.assertIn('/* Header\n "unmatched quote\n */\n', result) # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_css_comment_state_ignores_quotes_inside_comments_and_markers_in_strings.
        self.assertIn('.y { display: flex; } /* ' , result) # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_css_comment_state_ignores_quotes_inside_comments_and_markers_in_strings.
        self.assertEqual(annotate_source(Path("example.css"), result)[0], result) # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_css_comment_state_ignores_quotes_inside_comments_and_markers_in_strings.

    def test_comment_detection_ignores_url_and_xml_string_contents(self) -> None: # Explicação DevIN: Declara função Python test_comment_detection_ignores_url_and_xml_string_contents, com seus argumentos e lógica.
        self.assertFalse(has_inline_comment("$url = 'https://example.test/a';", "PHP")) # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_comment_detection_ignores_url_and_xml_string_contents.
        quote, closes_php = php_line_state("$xml = '<?xml version=\"1.0\"?>';", None) # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_comment_detection_ignores_url_and_xml_string_contents.
        self.assertIsNone(quote) # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_comment_detection_ignores_url_and_xml_string_contents.
        self.assertFalse(closes_php) # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_comment_detection_ignores_url_and_xml_string_contents.

    def test_strict_json_and_gitignore_are_not_annotated(self) -> None: # Explicação DevIN: Declara função Python test_strict_json_and_gitignore_are_not_annotated, com seus argumentos e lógica.
        self.assertEqual(NON_COMMENTABLE_SUFFIXES, {".json"}) # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_strict_json_and_gitignore_are_not_annotated.
        self.assertIn(".gitignore", NON_COMMENTABLE_NAMES) # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_strict_json_and_gitignore_are_not_annotated.
        self.assertNotIn(Path("composer.json"), source_paths()) # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_strict_json_and_gitignore_are_not_annotated.
        self.assertNotIn(Path(".gitignore"), source_paths()) # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_strict_json_and_gitignore_are_not_annotated.

    def test_multiline_template_literals_are_left_unchanged(self) -> None: # Explicação DevIN: Declara função Python test_multiline_template_literals_are_left_unchanged, com seus argumentos e lógica.
        source = 'const text = `first line\nsecond line\n`;\nconst ready = true;\n' # Explicação DevIN: Atribui resultado à variável Python source.
        result, added, skipped = annotate_source(Path("example.js"), source) # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_multiline_template_literals_are_left_unchanged.
        self.assertIn("first line\nsecond line\n`;", result) # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_multiline_template_literals_are_left_unchanged.
        self.assertEqual(added, 1) # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_multiline_template_literals_are_left_unchanged.
        self.assertGreaterEqual(skipped, 2) # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_multiline_template_literals_are_left_unchanged.

    def test_python_triple_quotes_inside_string_do_not_hide_following_code(self) -> None: # Explicação DevIN: Declara função Python test_python_triple_quotes_inside_string_do_not_hide_following_code, com seus argumentos e lógica.
        source = 'pattern = r"(\\"\\"\\"|\'\'\')"\nvalue = 1\n' # Explicação DevIN: Atribui resultado à variável Python source.
        result, _, _ = annotate_source(Path("example.py"), source) # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_python_triple_quotes_inside_string_do_not_hide_following_code.
        self.assertIn("value = 1 # " , result) # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_python_triple_quotes_inside_string_do_not_hide_following_code.
        self.assertEqual(annotate_source(Path("example.py"), result)[0], result) # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_python_triple_quotes_inside_string_do_not_hide_following_code.

    def test_python_multiline_string_contents_remain_unchanged(self) -> None: # Explicação DevIN: Declara função Python test_python_multiline_string_contents_remain_unchanged, com seus argumentos e lógica.
        source = 'message = """primeira\nsegunda\nterceira"""\nvalue = 1\n' # Explicação DevIN: Atribui resultado à variável Python source.
        result, _, _ = annotate_source(Path("example.py"), source) # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_python_multiline_string_contents_remain_unchanged.
        self.assertIn('message = """primeira\nsegunda\nterceira"""\n', result) # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_python_multiline_string_contents_remain_unchanged.
        self.assertIn("value = 1 # " , result) # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_python_multiline_string_contents_remain_unchanged.
        self.assertEqual(annotate_source(Path("example.py"), result)[0], result) # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_python_multiline_string_contents_remain_unchanged.

    def test_python_multiline_string_retains_annotation_like_text(self) -> None: # Explicação DevIN: Declara função Python test_python_multiline_string_retains_annotation_like_text, com seus argumentos e lógica.
        source = 'value = f"""first\ncontent # ' + LEGACY_MARKER + ' literal\n{1}\n"""\nready = True\n' # Explicação DevIN: Atribui resultado à variável Python source.
        result, _, _ = annotate_source(Path("example.py"), source) # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_python_multiline_string_retains_annotation_like_text.
        self.assertIn('value = f"""first\ncontent # ' + LEGACY_MARKER + ' literal\n{1}\n"""\n', result) # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_python_multiline_string_retains_annotation_like_text.
        self.assertIn("ready = True # " , result) # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_python_multiline_string_retains_annotation_like_text.

    def test_python_single_line_string_retains_annotation_like_text(self) -> None: # Explicação DevIN: Declara função Python test_python_single_line_string_retains_annotation_like_text, com seus argumentos e lógica.
        source = 'value = "conteúdo # ' + LEGACY_MARKER + ' literal"\n' # Explicação DevIN: Atribui resultado à variável Python source.
        result, _, _ = annotate_source(Path("example.py"), source) # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_python_single_line_string_retains_annotation_like_text.
        self.assertIn(source.rstrip(), result) # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_python_single_line_string_retains_annotation_like_text.
        self.assertEqual(annotate_source(Path("example.py"), result)[0], result) # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_python_single_line_string_retains_annotation_like_text.


if __name__ == "__main__": # Explicação DevIN: Avalia uma condição para decidir se o bloco Python seguinte será executado.
    unittest.main() # Explicação DevIN: Continua expressão ou bloco Python pertencente a função test_python_single_line_string_retains_annotation_like_text.
