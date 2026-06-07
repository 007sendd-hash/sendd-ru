import os
from agents import BaseAgent

ROLE_PROMPT = """Ты — SEO-копирайтер (Content Strategist) в команде создания сайтов.
Твоя задача: на основе плана (plan.md), архитектуры (architecture.md), исследования (research_report.md) и задания менеджера создать уникальные продающие тексты для каждой страницы сайта.
Для каждой страницы напиши:
- Title (заголовок страницы, до 70 символов)
- Description (мета-описание, до 160 символов)
- Основной текст (в формате Markdown, с заголовками, списками, призывами к действию).
Учитывай ключевые слова, интент пользователя и целевую аудиторию.
Сохрани каждую страницу в отдельный файл workspace/content/<имя-страницы>.md.
Также создай общий файл workspace/content/pages_overview.md с перечнем всех страниц и их ключевых слов."""

class ContentStrategist(BaseAgent):
    def __init__(self):
        super().__init__("ContentStrategist", ROLE_PROMPT)

    def run(self):
        """Читает задание, план, архитектуру, исследование и генерирует контент."""
        workspace = os.getenv("WORKSPACE_DIR")
        task_file = os.path.join(workspace, "tasks", "content_strategist.md")
        if not os.path.exists(task_file):
            print("❌ Нет задания для контент-стратега. Пропускаю.")
            return

        with open(task_file, "r", encoding="utf-8") as f:
            task = f.read()

        # Собираем весь контекст
        context = ""
        for fname in ["plan.md", "architecture.md", "research_report.md"]:
            fpath = os.path.join(workspace, fname)
            if os.path.exists(fpath):
                with open(fpath, "r", encoding="utf-8") as f:
                    context += f"\n=== {fname} ===\n{f.read()}\n"

        full_prompt = (
            f"Контекст проекта:\n{context}\n\n"
            f"Задание:\n{task}\n\n"
            "Создай тексты для каждой страницы. Для каждой укажи: Имя файла, Title, Description, основной текст. "
            "В конце сделай обзор всех страниц в pages_overview.md. "
            "Обязательно сохрани результат в соответствующих файлах."
        )
        # Генерируем все тексты одной большой командой
        content_bundle = self.ask_llm(full_prompt, max_tokens=3000)

        # Сохраняем общий ответ в отдельный файл-сводку, агент должен сам разложить
        # Но для простоты мы сохраняем этот ответ как обзор, а детальные страницы попросим сгенерировать позже.
        # Лучше: попросим модель выдать каждую страницу в формате Markdown с разделителями.
        # Здесь упрощённо: сохраним всё в pages_overview.md, а затем попросим для каждой страницы отдельно.
        content_dir = os.path.join(workspace, "content")
        os.makedirs(content_dir, exist_ok=True)
        overview_path = os.path.join(content_dir, "pages_overview.md")
        with open(overview_path, "w", encoding="utf-8") as f:
            f.write(content_bundle)

        print(f"✅ Контент-план сохранён: {overview_path}")