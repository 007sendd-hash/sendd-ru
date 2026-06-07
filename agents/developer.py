import os
from agents import BaseAgent

ROLE_PROMPT = """Ты — Fullstack Developer в команде создания сайтов.
Твоя задача: на основе дизайн-концепции (design/design_concept.md), контента (content/pages_overview.md) и архитектуры (architecture.md) создать файлы темы для InstantCMS 2.18.0.
Сгенерируй:
- style.css (основные стили темы, согласно дизайн-концепции)
- main.tpl.php (главный шаблон, использующий хуки InstantCMS)
- Дополнительные шаблоны страниц, если требуется (например, inner.tpl.php для внутренних страниц).
Используй стандартную структуру InstantCMS: тема лежит в /templates/название_темы/.
Сохрани все файлы в workspace/code/.
Пиши чистый, адаптивный код, с комментариями.

ВАЖНО: Для каждого файла сначала напиши строку === ИМЯ_ФАЙЛА === (например, === templates/mytheme/style.css ===). Имя файла должно быть относительным путём от папки code (например, style.css или templates/mytheme/style.css). Не добавляй workspace/code/ в начало."""

class Developer(BaseAgent):
    def __init__(self):
        super().__init__("Developer", ROLE_PROMPT)

    def run(self):
        """Читает задание, дизайн, контент и генерирует код."""
        workspace = os.getenv("WORKSPACE_DIR")
        task_file = os.path.join(workspace, "tasks", "developer.md")
        if not os.path.exists(task_file):
            print("❌ Нет задания для разработчика. Пропускаю.")
            return

        with open(task_file, "r", encoding="utf-8") as f:
            task = f.read()

        # Собираем контекст
        context = ""
        for fname in ["architecture.md", "design/design_concept.md", "content/pages_overview.md"]:
            fpath = os.path.join(workspace, fname)
            if os.path.exists(fpath):
                with open(fpath, "r", encoding="utf-8") as f:
                    context += f"\n=== {fname} ===\n{f.read()}\n"

        full_prompt = (
            f"Контекст проекта:\n{context}\n\n"
            f"Задание разработчику:\n{task}\n\n"
            "Сгенерируй все необходимые файлы темы InstantCMS. "
            "Выведи их с заголовками вида: === filename.ext ===, затем содержимое файла. "
            "Имя файла задавай относительным путём от папки code (например, style.css или templates/mytheme/style.css)."
        )
        raw_output = self.ask_llm(full_prompt, max_tokens=4000)

        # Парсим заголовки и сохраняем файлы
        code_dir = os.path.join(workspace, "code")
        os.makedirs(code_dir, exist_ok=True)

        current_file = None
        current_content = []
        for line in raw_output.split('\n'):
            stripped = line.strip()
            if stripped.startswith('===') and stripped.endswith('==='):
                # Сохраняем предыдущий файл
                if current_file and current_content:
                    self._save_file(code_dir, current_file, current_content)
                # Извлекаем имя нового файла, убирая возможные префиксы
                current_file = stripped.strip('= ').strip()
                # Удаляем префикс workspace/code/ или code/, если его случайно добавила модель
                current_file = current_file.replace('workspace/code/', '').replace('code/', '').lstrip('/')
                current_content = []
            else:
                if current_file:
                    current_content.append(line)

        # Сохраняем последний файл
        if current_file and current_content:
            self._save_file(code_dir, current_file, current_content)

        print("✅ Разработка завершена.")

    def _save_file(self, code_dir, rel_path, content_lines):
        """Сохраняет файл, создавая необходимые поддиректории."""
        # Убираем возможный начальный слеш
        rel_path = rel_path.lstrip('/')
        file_path = os.path.join(code_dir, rel_path)
        os.makedirs(os.path.dirname(file_path), exist_ok=True)
        with open(file_path, "w", encoding="utf-8") as f:
            f.write('\n'.join(content_lines))
        print(f"💾 Сохранён файл: {file_path}")