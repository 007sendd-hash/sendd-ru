import os
from dotenv import load_dotenv
from openai import OpenAI

load_dotenv()

class BaseAgent:
    def __init__(self, name, role_prompt, model=None):
        self.name = name
        self.role_prompt = role_prompt
        self.model = model or os.getenv("MODEL_CHAT")
        # Создаём OpenAI-клиент, указывая явно base_url и ключ
        self.client = OpenAI(
            base_url=os.getenv("ROUTERAI_BASE_URL"),
            api_key=os.getenv("ROUTERAI_API_KEY")
        )

    def ask_llm(self, prompt, model_override=None, **kwargs):
        model = model_override or self.model
        messages = [
            {"role": "system", "content": self.role_prompt},
            {"role": "user", "content": prompt}
        ]
        response = self.client.chat.completions.create(
            model=model,
            messages=messages,
            **kwargs
        )
        return response.choices[0].message.content.strip()