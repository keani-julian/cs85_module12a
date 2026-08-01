# CS 85 — Module 12A: AI Content Generator Reflections

### GitHub Repo: https://github.com/keani-julian/cs85_module12a

### Overview
A small Laravel app that writes AI generated marketing copy for you with the use of a free Google Gemini API key. 

With this app, you can choose three content types (blog post, meta description, or email subject line) and three tones (professional, casual, or humorous). The prompt changes based on both choices. 

Personally, the outcome of this project was cool and fun for me to see and work with. 


## Screenshot of app in action

![The AI Content Generator with a generated blog post draft](module12a-sc.png)

## Setup Instructions

**You'll need:** PHP 8.2+, Composer, and a free Gemini API key.

### Getting a free Gemini API key

1. Go to [aistudio.google.com/app/apikey](https://aistudio.google.com/app/apikey)
2. Sign in with a Google account
3. Click **Create API key** and copy it right away

No credit card required.

### Mac

```bash
git clone https://github.com/keani-julian/cs85_module12.git
cd cs85_module12
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
```

### Windows

Same steps, but two commands are different:

```cmd
copy .env.example .env
type nul > database\database.sqlite
```

Everything else is identical.

### Add your key

Open `.env` and fill in your key:

```
GEMINI_API_KEY=paste_your_key_here
GEMINI_API_URL=https://generativelanguage.googleapis.com/v1beta
GEMINI_MODEL=gemini-flash-latest
```

### Run it

With Laravel Herd the site is served automatically. Otherwise:

```bash
php artisan serve
```

Then open **/ai-form** — so `http://blog-ai.test/ai-form` with Herd, or `http://localhost:8000/ai-form` without.

## Reflection

**1. How did the AI output change when I modified the tone or role in the prompt?**

More than I expected. I set a different "role" for each tone (e.g. a professional tech blogger, a friendly conversational writer, or a witty copywriter) and that one sentence changed the whole feel of the output. The professional version used full sentences and a measured voice. The casual one used contractions and talked to me directly. The humorous tone actually generated not-so-bad iterations. 

**2. How did my prompt differ across the three content types, and why?**

Each type needed a different specs. The blog post asks for 400–600 words with subheadings and a conclusion. The meta description asks for one line of about 155 characters with no quotation marks, because that's what fits in a search result. The email subject line asks for under 60 characters and nothing else. Without those constraints the model wrote a paragraph every time, no matter what I picked. Being specific about format mattered more than being specific about topic.

**3. What would I improve about the API integration for a production app?**

Three things I ran into while building it:

- **Watch for model deprecations.** The model in the original instructions had already been retired and returned a 404. Keeping the model name in `.env` made it a one-line fix, but a real app should log a warning or fall back automatically instead of just failing.

- **Give the user feedback while waiting.** A blog post takes 10–20 seconds and the page just sits there. A loading spinner/bar/animation would go a long way for the user.

- I'd also **cache repeated requests** so asking for the same thing twice doesn't spend two API calls.
