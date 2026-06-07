import os
from dotenv import load_dotenv

from agents.manager import Manager
from agents.architect import Architect
from agents.researcher import Researcher
from agents.designer import Designer
from agents.content_strategist import ContentStrategist
from agents.developer import Developer
from agents.qa_engineer import QAEngineer
from agents.devops import DevOps

load_dotenv()

def main():
    print("🚀 AI-фабрика сайтов готова к работе.")
    project_brief = input("Опишите проект (сайт, CMS, цель):\n> ")

    # 1. Менеджер изучает задание и задаёт уточняющие вопросы
    manager = Manager()
    questions = manager.interrogate(project_brief)
    if questions.strip():
        print("\n🤔 Уточняющие вопросы от менеджера:\n")
        print(questions)
        user_answers = input("\nВаши ответы (можно развёрнуто):\n> ")
        # Объединяем исходное задание и ответы
        full_brief = f"{project_brief}\n\nОтветы на уточняющие вопросы:\n{user_answers}"
    else:
        full_brief = project_brief

    # 2. Создаём план с учётом ответов
    plan = manager.create_plan(full_brief)
    print("✅ План проекта создан (plan.md).")

    # 3. Архитектор
    architect = Architect()
    arch_task = f"Спроектируй архитектуру согласно плану (см. {os.getenv('WORKSPACE_DIR')}/plan.md)."
    manager.delegate("architect", arch_task)
    architect.run()
    print("✅ Архитектура спроектирована (architecture.md).")

    # 4. Исследователь
    researcher = Researcher()
    research_task = "Проанализируй конкурентов по ключевым словам из плана. Если в плане есть URL – используй их."
    manager.delegate("researcher", research_task)
    researcher.run()
    print("✅ Исследование конкурентов завершено (research_report.md).")

    # 5. Дизайнер
    designer = Designer()
    design_task = "Создай визуальную концепцию на основе архитектуры и исследования."
    manager.delegate("designer", design_task)
    designer.run()
    print("✅ Дизайн-концепция создана (design_concept.md).")

    # 6. Контент-стратег
    content = ContentStrategist()
    content_task = "Напиши SEO-тексты для всех страниц на основе семантики и структуры."
    manager.delegate("content_strategist", content_task)
    content.run()
    print("✅ Контент написан (content/).")

    # 7. Разработчик
    developer = Developer()
    dev_task = "Создай тему для InstantCMS по дизайну и контенту."
    manager.delegate("developer", dev_task)
    developer.run()
    print("✅ Тема и шаблоны созданы (code/).")

    # 8. QA
    qa = QAEngineer()
    qa_task = "Проверь код в workspace/code/."
    manager.delegate("qa", qa_task)
    qa.run()
    print("✅ Тестирование завершено (test_report.md).")

    # 9. DevOps
    devops = DevOps()
    deploy_task = "Если отчёт QA успешен, выполни деплой на Beget и пуш в GitHub."
    manager.delegate("devops", deploy_task)
    devops.run()
    print("✅ Деплой выполнен (или откат).")

    print("🏁 Проект завершён. Проверьте сайт.")

if __name__ == "__main__":
    main()