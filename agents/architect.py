import os
from agents import BaseAgent

ROLE_PROMPT = """Ты — Solution Architect в команде создания сайтов.
Твоя задача: на основе плана (plan.md) спроектировать техническую архитектуру сайта.
Определи: тип CMS (например, InstantCMS 2.18.0), структуру данных (категории, типы контента), нужные модули/плагины, иерархию шаблонов, интеграции.
Результат сохрани в workspace/architecture.md в формате Markdown.
Учитывай, что в будущем могут быть другие CMS (WordPress, Bitrix) – адаптируй подход."""

class Architect(BaseAgent):
    def __init__(self):
        super().__init__("Architect", ROLE_PROMPT)

    def run(self):
        """Читает задание от менеджера и создаёт архитектуру."""
        workspace = os.getenv("WORKSPACE_DIR")
        task_file = os.path.join(workspace, "tasks", "architect.md")
        if not os.path.exists(task_file):
            print("❌ Нет задания для архитектора. Пропускаю.")
            return

        with open(task_file, "r", encoding="utf-8") as f:
            task = f.read()

        # Читаем план для контекста
        plan_file = os.path.join(workspace, "plan.md")
        plan_context = ""
        if os.path.exists(plan_file):
            with open(plan_file, "r", encoding="utf-8") as f:
                plan_context = f.read()

        full_prompt = f"План проекта:\n{plan_context}\n\nЗадание:\n{task}\n\nСоздай architecture.md."
        architecture = self.ask_llm(full_prompt)

        arch_path = os.path.join(workspace, "architecture.md")
        with open(arch_path, "w", encoding="utf-8") as f:
            f.write(architecture)

        print(f"✅ Архитектура сохранена: {arch_path}")