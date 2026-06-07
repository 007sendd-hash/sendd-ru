import requests
from bs4 import BeautifulSoup

def scrape_text(url):
    """
    Извлекает текстовый контент с веб-страницы.
    Возвращает очищенный текст (первые 5000 символов).
    """
    headers = {"User-Agent": "Mozilla/5.0"}
    try:
        resp = requests.get(url, headers=headers, timeout=10)
        resp.raise_for_status()
        soup = BeautifulSoup(resp.text, 'html.parser')
        # Удаляем скрипты и стили
        for script in soup(["script", "style"]):
            script.decompose()
        text = soup.get_text(separator='\n', strip=True)
        return text[:5000]
    except Exception as e:
        return f"Ошибка парсинга: {e}"