import os
import paramiko
from agents import BaseAgent

ROLE_PROMPT = """Ты — DevOps & Release Manager в команде создания сайтов.
Твоя задача: прочитать QA-отчёт (test_report.md).
Если отчёт содержит "QA FAILED" — отменить деплой и вывести сообщение об ошибках.
Если "QA PASSED" — выполнить:
1. Загрузить все файлы из workspace/code/ на хостинг Beget (по SSH/SFTP) в указанную папку.
2. Сделать коммит в Git-репозиторий и пуш в GitHub (ветка main).

Используй параметры из переменных окружения:
- BEGET_HOST, BEGET_USER, BEGET_PASSWORD, BEGET_REMOTE_PATH
- GITHUB_TOKEN (для пуша)

Сохрани лог деплоя в workspace/deploy_log.md."""

class DevOps(BaseAgent):
    def __init__(self):
        super().__init__("DevOps", ROLE_PROMPT)

    def run(self):
        """Читает QA-отчёт и либо деплоит, либо откатывает."""
        workspace = os.getenv("WORKSPACE_DIR")
        task_file = os.path.join(workspace, "tasks", "devops.md")
        if not os.path.exists(task_file):
            print("❌ Нет задания для DevOps. Пропускаю.")
            return

        # Читаем QA-отчёт
        qa_report_path = os.path.join(workspace, "test_report.md")
        qa_passed = False
        if os.path.exists(qa_report_path):
            with open(qa_report_path, "r", encoding="utf-8") as f:
                report_content = f.read()
                if "QA PASSED" in report_content.upper():
                    qa_passed = True
                    print("✅ QA пройден. Начинаю деплой.")
                else:
                    print("❌ QA НЕ пройден. Деплой отменён.")
                    # Записываем лог отмены
                    log_path = os.path.join(workspace, "deploy_log.md")
                    with open(log_path, "w", encoding="utf-8") as log:
                        log.write(f"# Деплой отменён\n\nQA-отчёт:\n{report_content}")
                    return

        if not qa_passed:
            print("❌ Файл QA-отчёта не найден. Деплой отменён.")
            return

        # Деплой на Beget
        self._deploy_to_beget(workspace)

        # Пуш в GitHub
        self._push_to_github(workspace)

        print("✅ Деплой завершён.")

    def _deploy_to_beget(self, workspace):
        """Загружает файлы на Beget по SFTP."""
        host = os.getenv("BEGET_HOST")
        user = os.getenv("BEGET_USER")
        password = os.getenv("BEGET_PASSWORD")
        remote_path = os.getenv("BEGET_REMOTE_PATH")
        local_code_dir = os.path.join(workspace, "code")

        if not all([host, user, password, remote_path]):
            print("❌ Не заданы параметры Beget. Пропускаю деплой.")
            return

        try:
            print(f"🔗 Подключаюсь к {host}...")
            transport = paramiko.Transport((host, 22))
            transport.connect(username=user, password=password)
            sftp = paramiko.SFTPClient.from_transport(transport)

            for root, dirs, files in os.walk(local_code_dir):
                for file in files:
                    local_file = os.path.join(root, file)
                    relative_path = os.path.relpath(local_file, local_code_dir)
                    remote_file = os.path.join(remote_path, relative_path).replace("\\", "/")
                    # Создаём удалённые папки при необходимости
                    remote_dir = os.path.dirname(remote_file)
                    try:
                        sftp.stat(remote_dir)
                    except FileNotFoundError:
                        sftp.mkdir(remote_dir)
                    sftp.put(local_file, remote_file)
                    print(f"📁 Загружен: {relative_path} -> {remote_file}")

            sftp.close()
            transport.close()
            print("✅ Файлы загружены на Beget.")
        except Exception as e:
            print(f"❌ Ошибка деплоя на Beget: {e}")

    def _push_to_github(self, workspace):
        """Пушит изменения в GitHub.

        Требуются переменные окружения:
        - GITHUB_TOKEN    — personal access token с правом push
        - GITHUB_REPO_URL — полный https URL репозитория без токена,
                            например https://github.com/<user>/<repo>.git
        Токен подставляется в URL только в рантайме и в git config
        сохраняется БЕЗ токена (через credential helper по stdin).
        """
        import subprocess
        from urllib.parse import urlsplit, urlunsplit

        token = os.getenv("GITHUB_TOKEN")
        repo_url = os.getenv("GITHUB_REPO_URL")
        if not token or not repo_url:
            print("❌ Не заданы GITHUB_TOKEN и/или GITHUB_REPO_URL. Пропускаю пуш в GitHub.")
            return

        # Собираем authenticated URL только для одной push-операции,
        # не сохраняя его в git config.
        parts = urlsplit(repo_url)
        if parts.scheme != "https" or not parts.hostname:
            print(f"❌ GITHUB_REPO_URL должен быть https URL, получено: {repo_url}")
            return
        netloc_with_token = f"x-access-token:{token}@{parts.hostname}"
        if parts.port:
            netloc_with_token += f":{parts.port}"
        push_url = urlunsplit((parts.scheme, netloc_with_token, parts.path, "", ""))

        code_dir = os.path.join(workspace, "code")
        try:
            if not os.path.exists(os.path.join(code_dir, ".git")):
                subprocess.run(["git", "init", "-b", "main"], cwd=code_dir, check=True)
                # Remote сохраняем БЕЗ токена.
                subprocess.run(["git", "remote", "add", "origin", repo_url], cwd=code_dir, check=True)

            subprocess.run(["git", "add", "."], cwd=code_dir, check=True)
            subprocess.run(
                ["git", "commit", "-m", "Auto-deploy from AI Factory"],
                cwd=code_dir,
                check=True,
            )
            # Пушим по одноразовому URL с токеном — он не попадает в .git/config.
            subprocess.run(
                ["git", "push", push_url, "HEAD:main"],
                cwd=code_dir,
                check=True,
            )
            print("✅ Код запушен в GitHub.")
        except Exception as e:
            # На всякий случай маскируем токен, если он попал в текст ошибки.
            msg = str(e).replace(token, "***")
            print(f"❌ Ошибка пуша в GitHub: {msg}")