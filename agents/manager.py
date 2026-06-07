import os
from agents import BaseAgent

ROLE_PROMPT = """Ты — Project Manager в команде создания сайтов.
Твоя задача: получить описание проекта, проанализировать его, задать уточняющие вопросы и только потом составить детальный план.
У тебя есть доступ к папке /app/task/ (только чтение), где могут лежать файлы с требованиями, примерами, текстами. Прочитай их, если нужно.
При составлении плана учитывай: CMS (чаще всего InstantCMS 2.18.0), хостинг Beget, структуру страниц, ключевые слова, дизайн, контент, SEO.
План пиши в workspace/plan.md, задания агентам — в workspace/tasks/<имя_агента>.md."""

INTERROGATE_PROMPT = """Проанализируй следующее задание пользователя:
{user_input}

Сделай следующее:
1. Определи, какую реальную цель пытается решить пользователь.
2. Укажи предположения, которые делает пользователь (и которые могут быть ошибочными).
3. Покажи слепые зоны — что пользователь не учитывает.
4. Задай 3–5 уточняющих вопросов, ответы на которые критически важны для составления правильного плана.

Не давай никаких рекомендаций и не создавай план. Только анализ и вопросы."""

class Manager(BaseAgent):
    def __init__(self):
        super().__init__("Manager", ROLE_PROMPT)

    def interrogate(self, user_input):
        """Генерирует уточняющие вопросы, не создавая план."""
        # Сначала попробуем прочитать файлы из /app/task/
        task_context = self._read_task_folder()
        combined_input = f"{user_input}\n\nМатериалы из папки task:\n{task_context}" if task_context else user_input
        prompt = INTERROGATE_PROMPT.format(user_input=combined_input)
        return self.ask_llm(prompt)

    def _read_task_folder(self):
        """Читает текстовые файлы из /app/task/ (если они есть)."""
        task_dir = "/app/task"
        if not os.path.exists(task_dir):
            return ""
        contents = []
        for fname in os.listdir(task_dir):
            fpath = os.path.join(task_dir, fname)
            if os.path.isfile(fpath) and fname.lower().endswith(('.txt', '.md', '.csv', '.json')):
                try:
                    with open(fpath, "r", encoding="utf-8") as f:
                        contents.append(f"=== {fname} ===\n{f.read()}")
                except Exception:
                    pass
        return "\n\n".join(contents)

    def create_plan(self, full_brief):
        """Генерирует детальный план и сохраняет его в workspace/plan.md."""
        workspace = os.getenv("WORKSPACE_DIR")
        # Добавляем контекст из task, если ещё не добавлен
        task_context = self._read_task_folder()
        if task_context:
            full_brief = f"{full_brief}\n\nМатериалы из папки task:\n{task_context}"
        prompt = f"Составь подробный план для проекта: {full_brief}\nУкажи CMS, структуру, страницы, ключевые слова. Сохрани результат."
        plan_text = self.ask_llm(prompt)
        plan_path = os.path.join(workspace, "plan.md")
        os.makedirs(os.path.dirname(plan_path), exist_ok=True)
        with open(plan_path, "w", encoding="utf-8") as f:
            f.write(plan_text)
        return plan_text

    def delegate(self, agent_name, task):
        """Записывает задание для агента в файл workspace/tasks/<agent_name>.md."""
        workspace = os.getenv("WORKSPACE_DIR")
        tasks_dir = os.path.join(workspace, "tasks")
        os.makedirs(tasks_dir, exist_ok=True)
        task_path = os.path.join(tasks_dir, f"{agent_name}.md")
        with open(task_path, "w", encoding="utf-8") as f:
            f.write(task)
        print(f"📋 Задание для {agent_name} сохранено: {task_path}")