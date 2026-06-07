import os
from dotenv import load_dotenv
from agents.qa_engineer import QAEngineer
from agents.devops import DevOps

load_dotenv()

def main():
    print("🔄 Повторный запуск QA и DevOps...")
    qa = QAEngineer()
    qa.run()
    devops = DevOps()
    devops.run()
    print("✅ Проверка и деплой завершены.")

if __name__ == "__main__":
    main()