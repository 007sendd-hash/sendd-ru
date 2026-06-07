import os
import sys
sys.path.append(os.path.join(os.path.dirname(__file__), '..'))
from agents import BaseAgent
from tools.web_scraper import scrape_text

ROLE_PROMPT = """Ты — Market Researcher (исследователь рынка) в команде создания сайтов.
Твоя задача: проанализировать конкурентов из плана (plan.md) или задания.
Для каждого URL из задания используй инструмент scrape_text, чтобы получить контент страницы.
На основе полученных данных выдели: основные ключевые слова, структуру страниц, используемые модули, визуальные и текстовые приёмы.
Сформируй отчёт в workspace/research_report.md.
Если URL не указаны, предложи список типичных конкурентов для ниши и проанализируй их."""

class Researcher(BaseAgent):
    def __init__(self):
        super().__init__("Researcher", ROLE_PROMPT)

    def run(self):
        """Читает задание, парсит конкурентов, создаёт отчёт."""
        workspace = os.getenv("WORKSPACE_DIR")
        task_file = os.path.join(workspace, "tasks", "researcher.md")
        if not os.path.exists(task_file):
            print("❌ Нет задания для исследователя. Пропускаю.")
            return

        with open(task_file, "r", encoding="utf-8") as f:
            task = f.read()

        # Пытаемся извлечь URL из задания (простой способ)
        urls = [line.strip() for line in task.split('\n') if line.strip().startswith('http')]

        scraped_data = ""
        if urls:
            for url in urls:
                print(f"🔍 Парсинг: {url}")
                text = scrape_text(url)
                scraped_data += f"\n=== {url} ===\n{text}\n"

        # Контекст из плана
        plan_file = os.path.join(workspace, "plan.md")
        plan_context = ""
        if os.path.exists(plan_file):
            with open(plan_file, "r", encoding="utf-8") as f:
                plan_context = f.read()

        full_prompt = (
            f"План проекта:\n{plan_context}\n\n"
            f"Задание исследователю:\n{task}\n\n"
            f"Результаты парсинга:\n{scraped_data}\n\n"
            "Создай подробный research_report.md."
        )
        report = self.ask_llm(full_prompt)

        report_path = os.path.join(workspace, "research_report.md")
        with open(report_path, "w", encoding="utf-8") as f:
            f.write(report)

        print(f"✅ Отчёт об исследовании сохранён: {report_path}")