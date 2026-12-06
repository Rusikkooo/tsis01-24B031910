# Initial prompt and first output

## Initial prompt (first message to Claude Code, copied from my chat)

> так прочитай весь файл потом котоырй я тебе отправил / прочитай их всех/ потом здесь мы будем загружать some plagins which needed us(я буду тебе скинуть это здест и ты загружаешь) . потом ты мне задаешь вопросы и я тебе отвечу или мне предлагаешь варики я пикну варики и ты с этими же вариками работаешь дальше / понятно ?

English translation (added by me for the reader; the original above is unchanged): "So read the whole file I sent you, read all of them. Then here we will load some plugins that we need (I will send them here and you load them). Then you ask me questions, or offer me options, I pick an option and you keep working with the same options. Understood?"

The file I sent with it was the assignment text (TSIS #01). I also attached a list of plugins and the rules about `data-testid`, `data-section` and `html lang`.

## First output

Claude answered with questions and options (stack, style, contact method, sections, group, platform). After my answers it built a first static HTML version of the site without discussing the design with me. I did not accept it (see R-07 and R-08 in `docs/05_ai_review.md`): I wrote that the site was made badly and that I wanted to discuss every step first. The first version was deleted and never committed. The real work restarted after the choice "PHP without a database" (ai/exchange-01.md).
