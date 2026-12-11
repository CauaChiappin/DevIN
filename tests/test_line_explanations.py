"""Verifica explicações estruturais, cobertura e ausência de valores sensíveis.""" # Inicia ou encerra bloco de texto/documentação literal Python.
from __future__ import annotations # Importa módulo, nome ou função que será utilizado neste script Python.

import re # Importa módulo, nome ou função que será utilizado neste script Python.
from html.parser import HTMLParser # Importa módulo, nome ou função que será utilizado neste script Python.
import unittest # Importa módulo, nome ou função que será utilizado neste script Python.
from pathlib import Path # Importa módulo, nome ou função que será utilizado neste script Python.

from scripts.line_explanations import ( # Importa módulo, nome ou função que será utilizado neste script Python.
    LEGACY_MARKER, # Executa parte de uma expressão, chamada ou configuração Python.
    NON_COMMENTABLE_NAMES, # Executa parte de uma expressão, chamada ou configuração Python.
    NON_COMMENTABLE_SUFFIXES, # Executa parte de uma expressão, chamada ou configuração Python.
    annotate_source, # Executa parte de uma expressão, chamada ou configuração Python.
    has_inline_comment, # Executa parte de uma expressão, chamada ou configuração Python.
    line_explanation, # Executa parte de uma expressão, chamada ou configuração Python.
    php_line_state, # Executa parte de uma expressão, chamada ou configuração Python.
    source_paths, # Executa parte de uma expressão, chamada ou configuração Python.
) # Executa parte de uma expressão, chamada ou configuração Python.


class LineExplanationsTest(unittest.TestCase): # Declara classe Python LineExplanationsTest.
    def test_php_structures_are_classified(self) -> None: # Declara função Python test_php_structures_are_classified, com seus argumentos e lógica.
        result, _ = line_explanation("function csrfToken(): string {", "PHP", "trecho principal") # Continua expressão ou bloco Python pertencente a função test_php_structures_are_classified.
        self.assertIn("csrfToken", result) # Continua expressão ou bloco Python pertencente a função test_php_structures_are_classified.
        result, _ = line_explanation("if ($id < 1) {", "PHP", "trecho principal") # Continua expressão ou bloco Python pertencente a função test_php_structures_are_classified.
        self.assertIn("condicional", result) # Continua expressão ou bloco Python pertencente a função test_php_structures_are_classified.
        result, _ = line_explanation("$stmt->execute();", "PHP", "função pesquisa") # Continua expressão ou bloco Python pertencente a função test_php_structures_are_classified.
        self.assertIn("SQL", result) # Continua expressão ou bloco Python pertencente a função test_php_structures_are_classified.

    def test_css_and_html_structures_are_classified(self) -> None: # Declara função Python test_css_and_html_structures_are_classified, com seus argumentos e lógica.
        result, _ = line_explanation("display:flex;", "CSS", "bloco CSS") # Continua expressão ou bloco Python pertencente a função test_css_and_html_structures_are_classified.
        self.assertIn("layout", result) # Continua expressão ou bloco Python pertencente a função test_css_and_html_structures_are_classified.
        result, _ = line_explanation('<button aria-label="Enviar mensagem">', "HTML", "trecho principal") # Continua expressão ou bloco Python pertencente a função test_css_and_html_structures_are_classified.
        self.assertIn("botão", result) # Continua expressão ou bloco Python pertencente a função test_css_and_html_structures_are_classified.
        self.assertIn("acessibilidade", result) # Continua expressão ou bloco Python pertencente a função test_css_and_html_structures_are_classified.

    def test_configuration_never_copies_api_keys(self) -> None: # Declara função Python test_configuration_never_copies_api_keys, com seus argumentos e lógica.
        secret = "sk-or-v1-THIS_IS_A_SENTINEL_DO_NOT_COPY" # Atribui resultado à variável Python secret.
        for line, language in [ # Inicia laço Python para percorrer dados ou repetir enquanto houver condição.
            ("DEVIN_JARVIS_API_KEY=" + secret, "dotenv"), # Continua expressão ou bloco Python pertencente a função test_configuration_never_copies_api_keys.
            ("DB_PASS=" + secret, "dotenv"), # Continua expressão ou bloco Python pertencente a função test_configuration_never_copies_api_keys.
        ]: # Continua expressão ou bloco Python pertencente a função test_configuration_never_copies_api_keys.
            explanation, _ = line_explanation(line, language, "trecho principal") # Continua expressão ou bloco Python pertencente a função test_configuration_never_copies_api_keys.
            self.assertNotIn(secret, explanation) # Continua expressão ou bloco Python pertencente a função test_configuration_never_copies_api_keys.
            self.assertIn("variável", explanation) # Continua expressão ou bloco Python pertencente a função test_configuration_never_copies_api_keys.

    def test_comments_are_added_inside_source_and_are_idempotent(self) -> None: # Declara função Python test_comments_are_added_inside_source_and_are_idempotent, com seus argumentos e lógica.
        path = Path("example.js") # Atribui resultado à variável Python path.
        source = "const total = 2;\nreturn total;\n" # Atribui resultado à variável Python source.
        once, added, _ = annotate_source(path, source) # Continua expressão ou bloco Python pertencente a função test_comments_are_added_inside_source_and_are_idempotent.
        twice, added_again, _ = annotate_source(path, once) # Continua expressão ou bloco Python pertencente a função test_comments_are_added_inside_source_and_are_idempotent.
        self.assertEqual(added, 2) # Continua expressão ou bloco Python pertencente a função test_comments_are_added_inside_source_and_are_idempotent.
        self.assertEqual(added_again, 0) # Continua expressão ou bloco Python pertencente a função test_comments_are_added_inside_source_and_are_idempotent.
        self.assertEqual(once, twice) # Continua expressão ou bloco Python pertencente a função test_comments_are_added_inside_source_and_are_idempotent.
        self.assertNotIn(LEGACY_MARKER, once) # Continua expressão ou bloco Python pertencente a função test_comments_are_added_inside_source_and_are_idempotent.
        self.assertIn("const total = 2; // Declara variável JavaScript total", once) # Continua expressão ou bloco Python pertencente a função test_comments_are_added_inside_source_and_are_idempotent.

    def test_legacy_comments_keep_explanation_without_label(self) -> None: # Declara função Python test_legacy_comments_keep_explanation_without_label, com seus argumentos e lógica.
        source = "const total = 2; // " + LEGACY_MARKER + " Guarda a quantidade.\n// Comentário manual.\n" # Atribui resultado à variável Python source.
        result, _, _ = annotate_source(Path("example.js"), source) # Continua expressão ou bloco Python pertencente a função test_legacy_comments_keep_explanation_without_label.
        self.assertEqual(result, "const total = 2; // Guarda a quantidade.\n// Comentário manual.\n") # Continua expressão ou bloco Python pertencente a função test_legacy_comments_keep_explanation_without_label.
        self.assertEqual(annotate_source(Path("example.js"), result)[0], result) # Continua expressão ou bloco Python pertencente a função test_legacy_comments_keep_explanation_without_label.

    def test_plain_comments_on_multiline_literal_closures_are_idempotent(self) -> None: # Declara função Python test_plain_comments_on_multiline_literal_closures_are_idempotent, com seus argumentos e lógica.
        source = "<?php\n$value = \"first\nsecond\";\n" # Atribui resultado à variável Python source.
        once, _, _ = annotate_source(Path("example.php"), source) # Continua expressão ou bloco Python pertencente a função test_plain_comments_on_multiline_literal_closures_are_idempotent.
        self.assertEqual(annotate_source(Path("example.php"), once)[0], once) # Continua expressão ou bloco Python pertencente a função test_plain_comments_on_multiline_literal_closures_are_idempotent.
        self.assertNotIn(LEGACY_MARKER, once) # Continua expressão ou bloco Python pertencente a função test_plain_comments_on_multiline_literal_closures_are_idempotent.

    def test_standalone_and_duplicate_legacy_labels_are_removed(self) -> None: # Declara função Python test_standalone_and_duplicate_legacy_labels_are_removed, com seus argumentos e lógica.
        source = "/* " + LEGACY_MARKER + " Fecha o bloco. */ /* " + LEGACY_MARKER + " Fecha o bloco. */\n" # Atribui resultado à variável Python source.
        result, _, _ = annotate_source(Path("example.css"), source) # Continua expressão ou bloco Python pertencente a função test_standalone_and_duplicate_legacy_labels_are_removed.
        self.assertNotIn(LEGACY_MARKER, result) # Continua expressão ou bloco Python pertencente a função test_standalone_and_duplicate_legacy_labels_are_removed.
        self.assertIn("/* Fecha o bloco. */", result) # Continua expressão ou bloco Python pertencente a função test_standalone_and_duplicate_legacy_labels_are_removed.
        self.assertEqual(annotate_source(Path("example.css"), result)[0], result) # Continua expressão ou bloco Python pertencente a função test_standalone_and_duplicate_legacy_labels_are_removed.

    def test_html_script_and_style_use_their_native_comment_syntax(self) -> None: # Declara função Python test_html_script_and_style_use_their_native_comment_syntax, com seus argumentos e lógica.
        source = ( # Atribui resultado à variável Python source.
            "<main>\n" # Continua expressão ou bloco Python pertencente a função test_html_script_and_style_use_their_native_comment_syntax.
            "<script>\n" # Continua expressão ou bloco Python pertencente a função test_html_script_and_style_use_their_native_comment_syntax.
            "const ready = true;\n" # Continua expressão ou bloco Python pertencente a função test_html_script_and_style_use_their_native_comment_syntax.
            "</script>\n" # Continua expressão ou bloco Python pertencente a função test_html_script_and_style_use_their_native_comment_syntax.
            "<style>\n" # Continua expressão ou bloco Python pertencente a função test_html_script_and_style_use_their_native_comment_syntax.
            ".card {\n" # Continua expressão ou bloco Python pertencente a função test_html_script_and_style_use_their_native_comment_syntax.
            "display: flex;\n" # Continua expressão ou bloco Python pertencente a função test_html_script_and_style_use_their_native_comment_syntax.
            "}\n" # Continua expressão ou bloco Python pertencente a função test_html_script_and_style_use_their_native_comment_syntax.
            "</style>\n" # Continua expressão ou bloco Python pertencente a função test_html_script_and_style_use_their_native_comment_syntax.
            "</main>\n" # Continua expressão ou bloco Python pertencente a função test_html_script_and_style_use_their_native_comment_syntax.
        ) # Continua expressão ou bloco Python pertencente a função test_html_script_and_style_use_their_native_comment_syntax.
        result, _, _ = annotate_source(Path("page.html"), source) # Continua expressão ou bloco Python pertencente a função test_html_script_and_style_use_their_native_comment_syntax.
        self.assertIn("const ready = true; // " , result) # Continua expressão ou bloco Python pertencente a função test_html_script_and_style_use_their_native_comment_syntax.
        self.assertIn(".card { /* " , result) # Continua expressão ou bloco Python pertencente a função test_html_script_and_style_use_their_native_comment_syntax.
        self.assertIn("<main> <!-- " , result) # Continua expressão ou bloco Python pertencente a função test_html_script_and_style_use_their_native_comment_syntax.
        self.assertIn("<script>\n", result) # Continua expressão ou bloco Python pertencente a função test_html_script_and_style_use_their_native_comment_syntax.
        self.assertNotIn("<script> <!-- " , result) # Continua expressão ou bloco Python pertencente a função test_html_script_and_style_use_their_native_comment_syntax.

    def test_multiline_title_text_is_not_changed_by_html_comments(self) -> None: # Declara função Python test_multiline_title_text_is_not_changed_by_html_comments, com seus argumentos e lógica.
        source = "<title>\nPage title\n</title>\n" # Atribui resultado à variável Python source.
        result, _, skipped = annotate_source(Path("page.html"), source) # Continua expressão ou bloco Python pertencente a função test_multiline_title_text_is_not_changed_by_html_comments.
        self.assertEqual(result, source) # Continua expressão ou bloco Python pertencente a função test_multiline_title_text_is_not_changed_by_html_comments.
        self.assertEqual(skipped, 3) # Continua expressão ou bloco Python pertencente a função test_multiline_title_text_is_not_changed_by_html_comments.

    def test_php_templates_switch_comment_syntax_at_php_boundaries(self) -> None: # Declara função Python test_php_templates_switch_comment_syntax_at_php_boundaries, com seus argumentos e lógica.
        source = "<?php\n$ready = true;\n?>\n<div>Ready</div>\n" # Atribui resultado à variável Python source.
        result, _, _ = annotate_source(Path("page.php"), source) # Continua expressão ou bloco Python pertencente a função test_php_templates_switch_comment_syntax_at_php_boundaries.
        self.assertIn("$ready = true; // " , result) # Continua expressão ou bloco Python pertencente a função test_php_templates_switch_comment_syntax_at_php_boundaries.
        self.assertIn("?>\n", result) # Continua expressão ou bloco Python pertencente a função test_php_templates_switch_comment_syntax_at_php_boundaries.
        self.assertIn("<div>Ready</div> <!-- " , result) # Continua expressão ou bloco Python pertencente a função test_php_templates_switch_comment_syntax_at_php_boundaries.

    def test_php_multiline_tag_ignores_php_closing_delimiter(self) -> None: # Declara função Python test_php_multiline_tag_ignores_php_closing_delimiter, com seus argumentos e lógica.
        source = ( # Atribui resultado à variável Python source.
            '<article class="report"\n' # Continua expressão ou bloco Python pertencente a função test_php_multiline_tag_ignores_php_closing_delimiter.
            '    data-name="<?= h($name) ?>"\n' # Continua expressão ou bloco Python pertencente a função test_php_multiline_tag_ignores_php_closing_delimiter.
            '    data-profile-report-card\n' # Continua expressão ou bloco Python pertencente a função test_php_multiline_tag_ignores_php_closing_delimiter.
            '    data-decision="<?= $status > 1 ? 1 : 0 ?>">\n' # Continua expressão ou bloco Python pertencente a função test_php_multiline_tag_ignores_php_closing_delimiter.
            '    <p>Denúncia</p>\n' # Continua expressão ou bloco Python pertencente a função test_php_multiline_tag_ignores_php_closing_delimiter.
            '</article>\n' # Continua expressão ou bloco Python pertencente a função test_php_multiline_tag_ignores_php_closing_delimiter.
        ) # Continua expressão ou bloco Python pertencente a função test_php_multiline_tag_ignores_php_closing_delimiter.
        result, _, _ = annotate_source(Path("admin.php"), source) # Continua expressão ou bloco Python pertencente a função test_php_multiline_tag_ignores_php_closing_delimiter.
        self.assertEqual(result.splitlines()[:4], source.splitlines()[:4]) # Continua expressão ou bloco Python pertencente a função test_php_multiline_tag_ignores_php_closing_delimiter.
        self.assertEqual(annotate_source(Path("admin.php"), result)[0], result) # Continua expressão ou bloco Python pertencente a função test_php_multiline_tag_ignores_php_closing_delimiter.

    def test_admin_report_card_attributes_are_not_rendered_as_text(self) -> None: # Declara função Python test_admin_report_card_attributes_are_not_rendered_as_text, com seus argumentos e lógica.
        admin = (Path(__file__).resolve().parents[1] / "php/adm.php").read_text(encoding="utf-8") # Atribui resultado à variável Python admin.
        start = admin.index('<article class="item-card report-card profile-report-card"') # Atribui resultado à variável Python start.
        end = admin.index('<span class="card-avatar">', start) # Atribui resultado à variável Python end.
        fragment = re.sub(r"<\?=.*?\?>", "test-value", admin[start:end], flags=re.S) # Atribui resultado à variável Python fragment.
        class CardParser(HTMLParser): # Declara classe Python CardParser.
            def __init__(self): # Declara função Python __init__, com seus argumentos e lógica.
                super().__init__() # Continua expressão ou bloco Python pertencente a função __init__.
                self.attributes = {} # Continua expressão ou bloco Python pertencente a função __init__.
                self.data = [] # Continua expressão ou bloco Python pertencente a função __init__.
            def handle_starttag(self, tag, attrs): # Declara função Python handle_starttag, com seus argumentos e lógica.
                if tag == "article": # Avalia uma condição para decidir se o bloco Python seguinte será executado.
                    self.attributes = dict(attrs) # Continua expressão ou bloco Python pertencente a função handle_starttag.
            def handle_data(self, text): # Declara função Python handle_data, com seus argumentos e lógica.
                self.data.append(text) # Continua expressão ou bloco Python pertencente a função handle_data.
        parser = CardParser() # Atribui resultado à variável Python parser.
        parser.feed(fragment) # Continua expressão ou bloco Python pertencente a função handle_data.
        for field in ("data-profile-report-card", "data-report-id", "data-profile-report-reporter", "data-report-decision"): # Inicia laço Python para percorrer dados ou repetir enquanto houver condição.
            self.assertIn(field, parser.attributes) # Continua expressão ou bloco Python pertencente a função handle_data.
        self.assertEqual("".join(parser.data).strip(), "") # Continua expressão ou bloco Python pertencente a função handle_data.
        self.assertFalse(any(name.startswith("<!--") for name in parser.attributes)) # Continua expressão ou bloco Python pertencente a função handle_data.

    def test_php_template_starting_with_html_keeps_comments_invisible(self) -> None: # Declara função Python test_php_template_starting_with_html_keeps_comments_invisible, com seus argumentos e lógica.
        source = "<footer>\n<p>Rodapé</p>\n<?= date('Y') ?>\n</footer>\n" # Atribui resultado à variável Python source.
        result, _, _ = annotate_source(Path("footer.php"), source) # Continua expressão ou bloco Python pertencente a função test_php_template_starting_with_html_keeps_comments_invisible.
        self.assertIn("<footer> <!-- " , result) # Continua expressão ou bloco Python pertencente a função test_php_template_starting_with_html_keeps_comments_invisible.
        self.assertIn("<p>Rodapé</p> <!-- " , result) # Continua expressão ou bloco Python pertencente a função test_php_template_starting_with_html_keeps_comments_invisible.
        self.assertNotIn("<footer> // " , result) # Continua expressão ou bloco Python pertencente a função test_php_template_starting_with_html_keeps_comments_invisible.
        self.assertEqual(annotate_source(Path("footer.php"), result)[0], result) # Continua expressão ou bloco Python pertencente a função test_php_template_starting_with_html_keeps_comments_invisible.

    def test_css_multiline_comments_are_not_closed_by_annotations(self) -> None: # Declara função Python test_css_multiline_comments_are_not_closed_by_annotations, com seus argumentos e lógica.
        source = "/* Heading\n   Section title\n   ===== */\n.layout {\n  display: flex;\n}\n" # Atribui resultado à variável Python source.
        result, _, _ = annotate_source(Path("example.css"), source) # Continua expressão ou bloco Python pertencente a função test_css_multiline_comments_are_not_closed_by_annotations.
        self.assertIn("/* Heading\n   Section title\n   ===== */\n", result) # Continua expressão ou bloco Python pertencente a função test_css_multiline_comments_are_not_closed_by_annotations.
        self.assertIn(".layout { /* " , result) # Continua expressão ou bloco Python pertencente a função test_css_multiline_comments_are_not_closed_by_annotations.
        self.assertEqual(annotate_source(Path("example.css"), result)[0], result) # Continua expressão ou bloco Python pertencente a função test_css_multiline_comments_are_not_closed_by_annotations.

    def test_css_comment_state_ignores_quotes_inside_comments_and_markers_in_strings(self) -> None: # Declara função Python test_css_comment_state_ignores_quotes_inside_comments_and_markers_in_strings, com seus argumentos e lógica.
        source = '/* Header\n "unmatched quote\n */\n.x { content: "/*"; }\n.y { display: flex; }\n' # Atribui resultado à variável Python source.
        result, _, _ = annotate_source(Path("example.css"), source) # Continua expressão ou bloco Python pertencente a função test_css_comment_state_ignores_quotes_inside_comments_and_markers_in_strings.
        self.assertIn('/* Header\n "unmatched quote\n */\n', result) # Continua expressão ou bloco Python pertencente a função test_css_comment_state_ignores_quotes_inside_comments_and_markers_in_strings.
        self.assertIn('.y { display: flex; } /* ' , result) # Continua expressão ou bloco Python pertencente a função test_css_comment_state_ignores_quotes_inside_comments_and_markers_in_strings.
        self.assertEqual(annotate_source(Path("example.css"), result)[0], result) # Continua expressão ou bloco Python pertencente a função test_css_comment_state_ignores_quotes_inside_comments_and_markers_in_strings.

    def test_comment_detection_ignores_url_and_xml_string_contents(self) -> None: # Declara função Python test_comment_detection_ignores_url_and_xml_string_contents, com seus argumentos e lógica.
        self.assertFalse(has_inline_comment("$url = 'https://example.test/a';", "PHP")) # Continua expressão ou bloco Python pertencente a função test_comment_detection_ignores_url_and_xml_string_contents.
        quote, closes_php = php_line_state("$xml = '<?xml version=\"1.0\"?>';", None) # Continua expressão ou bloco Python pertencente a função test_comment_detection_ignores_url_and_xml_string_contents.
        self.assertIsNone(quote) # Continua expressão ou bloco Python pertencente a função test_comment_detection_ignores_url_and_xml_string_contents.
        self.assertFalse(closes_php) # Continua expressão ou bloco Python pertencente a função test_comment_detection_ignores_url_and_xml_string_contents.

    def test_strict_json_and_gitignore_are_not_annotated(self) -> None: # Declara função Python test_strict_json_and_gitignore_are_not_annotated, com seus argumentos e lógica.
        self.assertEqual(NON_COMMENTABLE_SUFFIXES, {".json"}) # Continua expressão ou bloco Python pertencente a função test_strict_json_and_gitignore_are_not_annotated.
        self.assertIn(".gitignore", NON_COMMENTABLE_NAMES) # Continua expressão ou bloco Python pertencente a função test_strict_json_and_gitignore_are_not_annotated.
        self.assertNotIn(Path("composer.json"), source_paths()) # Continua expressão ou bloco Python pertencente a função test_strict_json_and_gitignore_are_not_annotated.
        self.assertNotIn(Path(".gitignore"), source_paths()) # Continua expressão ou bloco Python pertencente a função test_strict_json_and_gitignore_are_not_annotated.

    def test_multiline_template_literals_are_left_unchanged(self) -> None: # Declara função Python test_multiline_template_literals_are_left_unchanged, com seus argumentos e lógica.
        source = 'const text = `first line\nsecond line\n`;\nconst ready = true;\n' # Atribui resultado à variável Python source.
        result, added, skipped = annotate_source(Path("example.js"), source) # Continua expressão ou bloco Python pertencente a função test_multiline_template_literals_are_left_unchanged.
        self.assertIn("first line\nsecond line\n`;", result) # Continua expressão ou bloco Python pertencente a função test_multiline_template_literals_are_left_unchanged.
        self.assertEqual(added, 1) # Continua expressão ou bloco Python pertencente a função test_multiline_template_literals_are_left_unchanged.
        self.assertGreaterEqual(skipped, 2) # Continua expressão ou bloco Python pertencente a função test_multiline_template_literals_are_left_unchanged.

    def test_python_triple_quotes_inside_string_do_not_hide_following_code(self) -> None: # Declara função Python test_python_triple_quotes_inside_string_do_not_hide_following_code, com seus argumentos e lógica.
        source = 'pattern = r"(\\"\\"\\"|\'\'\')"\nvalue = 1\n' # Atribui resultado à variável Python source.
        result, _, _ = annotate_source(Path("example.py"), source) # Continua expressão ou bloco Python pertencente a função test_python_triple_quotes_inside_string_do_not_hide_following_code.
        self.assertIn("value = 1 # " , result) # Continua expressão ou bloco Python pertencente a função test_python_triple_quotes_inside_string_do_not_hide_following_code.
        self.assertEqual(annotate_source(Path("example.py"), result)[0], result) # Continua expressão ou bloco Python pertencente a função test_python_triple_quotes_inside_string_do_not_hide_following_code.

    def test_python_multiline_string_contents_remain_unchanged(self) -> None: # Declara função Python test_python_multiline_string_contents_remain_unchanged, com seus argumentos e lógica.
        source = 'message = """primeira\nsegunda\nterceira"""\nvalue = 1\n' # Atribui resultado à variável Python source.
        result, _, _ = annotate_source(Path("example.py"), source) # Continua expressão ou bloco Python pertencente a função test_python_multiline_string_contents_remain_unchanged.
        self.assertIn('message = """primeira\nsegunda\nterceira"""\n', result) # Continua expressão ou bloco Python pertencente a função test_python_multiline_string_contents_remain_unchanged.
        self.assertIn("value = 1 # " , result) # Continua expressão ou bloco Python pertencente a função test_python_multiline_string_contents_remain_unchanged.
        self.assertEqual(annotate_source(Path("example.py"), result)[0], result) # Continua expressão ou bloco Python pertencente a função test_python_multiline_string_contents_remain_unchanged.

    def test_python_multiline_string_retains_annotation_like_text(self) -> None: # Declara função Python test_python_multiline_string_retains_annotation_like_text, com seus argumentos e lógica.
        source = 'value = f"""first\ncontent # ' + LEGACY_MARKER + ' literal\n{1}\n"""\nready = True\n' # Atribui resultado à variável Python source.
        result, _, _ = annotate_source(Path("example.py"), source) # Continua expressão ou bloco Python pertencente a função test_python_multiline_string_retains_annotation_like_text.
        self.assertIn('value = f"""first\ncontent # ' + LEGACY_MARKER + ' literal\n{1}\n"""\n', result) # Continua expressão ou bloco Python pertencente a função test_python_multiline_string_retains_annotation_like_text.
        self.assertIn("ready = True # " , result) # Continua expressão ou bloco Python pertencente a função test_python_multiline_string_retains_annotation_like_text.

    def test_python_single_line_string_retains_annotation_like_text(self) -> None: # Declara função Python test_python_single_line_string_retains_annotation_like_text, com seus argumentos e lógica.
        source = 'value = "conteúdo # ' + LEGACY_MARKER + ' literal"\n' # Atribui resultado à variável Python source.
        result, _, _ = annotate_source(Path("example.py"), source) # Continua expressão ou bloco Python pertencente a função test_python_single_line_string_retains_annotation_like_text.
        self.assertIn(source.rstrip(), result) # Continua expressão ou bloco Python pertencente a função test_python_single_line_string_retains_annotation_like_text.
        self.assertEqual(annotate_source(Path("example.py"), result)[0], result) # Continua expressão ou bloco Python pertencente a função test_python_single_line_string_retains_annotation_like_text.


if __name__ == "__main__": # Avalia uma condição para decidir se o bloco Python seguinte será executado.
    unittest.main() # Continua expressão ou bloco Python pertencente a função test_python_single_line_string_retains_annotation_like_text.
