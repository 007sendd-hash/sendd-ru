import os
from agents import BaseAgent

ROLE_PROMPT = """Ты — Creative Director (дизайнер) в команде создания сайтов.
Твоя задача: на основе архитектуры (architecture.md) и исследования конкурентов (research_report.md) разработать визуальную концепцию.
Определи:
- Цветовую палитру (основные и дополнительные цвета, HEX-коды)
- Рекомендуемые шрифты (заголовки и основной текст)
- Стиль изображений (фото, иллюстрации, иконки)
- Промпты для генерации логотипа и ключевых изображений.
Результат сохрани в workspace/design/design_concept.md."""

class Designer(BaseAgent):
    def __init__(self):
        super().__init__("Designer", ROLE_PROMPT)

    def run(self):
        """Читает задание, архитектуру, исследование и создаёт дизайн-концепцию."""
        workspace = os.getenv("WORKSPACE_DIR")
        task_file = os.path.join(workspace, "tasks", "designer.md")
        if not os.path.exists(task_file):
            print("❌ Нет задания для дизайнера. Пропускаю.")
            return

        with open(task_file, "r", encoding="utf-8") as f:
            task = f.read()

        # Собираем контекст
        context = ""
        for fname in ["architecture.md", "research_report.md"]:
            fpath = os.path.join(workspace, fname)
            if os.path.exists(fpath):
                with open(fpath, "r", encoding="utf-8") as f:
                    context += f"\n=== {fname} ===\n{f.read()}\n"

        full_prompt = f"Контекст проекта:\n{context}\n\nЗадание:\n{task}\n\nРазработай design_concept.md."
        concept = self.ask_llm(full_prompt)

        # Сохраняем концепцию
        design_dir = os.path.join(workspace, "design")
        os.makedirs(design_dir, exist_ok=True)
        concept_path = os.path.join(design_dir, "design_concept.md")
        with open(concept_path, "w", encoding="utf-8") as f:
            f.write(concept)

        print(f"✅ Дизайн-концепция сохранена: {concept_path}")