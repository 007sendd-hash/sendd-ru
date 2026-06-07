import os
from agents import BaseAgent

ROLE_PROMPT = """Ты — QA Engineer (тестировщик) в команде создания сайтов.
Твоя задача: проверить готовый код в workspace/code/.
Критерии проверки:
1. Валидность HTML (закрыты ли теги, правильная вложенность).
2. Наличие обязательных мета-тегов (title, description, viewport).
3. Адаптивность (использование media queries, flex/grid).
4. Отсутствие битых ссылок и пустых атрибутов src/href.
5. Наличие всех необходимых файлов (style.css, main.tpl.php и др. согласно архитектуре).
6. Соответствие кода стандартам InstantCMS 2.18.0.

Если ошибок нет, напиши "QA PASSED" в начале отчёта.
Если есть критические ошибки, напиши "QA FAILED" и перечисли их.
Сохрани отчёт в workspace/test_report.md."""

class QAEngineer(BaseAgent):
    def __init__(self):
        super().__init__("QAEngineer", ROLE_PROMPT)

    def run(self):
        """Читает задание и код, создаёт отчёт о тестировании."""
        workspace = os.getenv("WORKSPACE_DIR")
        task_file = os.path.join(workspace, "tasks", "qa.md")
        if not os.path.exists(task_file):
            print("❌ Нет задания для QA. Пропускаю.")
            return

        with open(task_file, "r", encoding="utf-8") as f:
            task = f.read()

        # Собираем весь код
        code_dir = os.path.join(workspace, "code")
        code_context = ""
        if os.path.exists(code_dir):
            for fname in os.listdir(code_dir):
                fpath = os.path.join(code_dir, fname)
                if os.path.isfile(fpath):
                    with open(fpath, "r", encoding="utf-8") as f:
                        code_context += f"\n=== {fname} ===\n{f.read()}\n"

        # Также даём архитектуру для сверки
        arch_path = os.path.join(workspace, "architecture.md")
        arch_context = ""
        if os.path.exists(arch_path):
            with open(arch_path, "r", encoding="utf-8") as f:
                arch_context = f.read()

        full_prompt = (
            f"Архитектура:\n{arch_context}\n\n"
            f"Код проекта:\n{code_context}\n\n"
            f"Задание:\n{task}\n\n"
            "Проверь код согласно критериям. Создай test_report.md."
        )
        report = self.ask_llm(full_prompt)

        report_path = os.path.join(workspace, "test_report.md")
        with open(report_path, "w", encoding="utf-8") as f:
            f.write(report)

        print(f"✅ QA-отчёт сохранён: {report_path}")