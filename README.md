[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](./LICENSE)

# ❄️ Frostgate RPG

**Frostgate RPG** is a text-based role-playing game that demonstrates  
**Domain-Driven Design (DDD)** and **domain events** through an interactive narrative with branching choices and multiple endings.

> _Every choice leaves a trace in the frost._

---

## 🎮 Game Overview

The player explores a short campaign called **“The Frost Gate”**:

- earns experience through battles and quests,
- makes moral choices that influence the story,
- levels up the character,
- reaches one of two endings: **Good** or **Bad**.

Although presented as a game, the project is primarily an **architectural demonstration** of clean domain modeling and event-driven behavior.

---

## 🧩 Core Concepts

### Domain Events

The game reacts to meaningful changes in the domain via events:

- `ExperienceGainedEvent` — character gains XP
- `LevelUpEvent` — character reaches a new level
- `ChoiceMadeEvent` — player makes a narrative choice
- `EndingReachedEvent` — campaign reaches a final outcome

Each event is published and handled independently, keeping business logic clean and decoupled.

---

## 🏗️ Architecture (DDD)

The project follows a layered **Domain-Driven Design** structure:

```
src/
├── Domain/ # Pure business logic
│ ├── Character/ # Character aggregate, leveling rules
│ ├── Campaign/ # Campaign aggregate, story choices & endings
│ └── Common/ # Domain event base & traits
│
├── Application/ # Use cases (commands & handlers)
│
├── Infrastructure/ # Event bus, repositories, handlers (side effects)
│
└── UI/ # CLI interface (text-based game)
```

### Responsibilities

- **Domain** — rules, invariants, and events
- **Application** — orchestration of use cases
- **Infrastructure** — event handling, persistence, UI reactions
- **UI** — user interaction and presentation

---

## 🧠 Story & Endings

The campaign consists of three narrative scenes.  
Each decision affects the character’s **morality score**.

- **Good Ending** — achieved through honest or selfless choices
- **Bad Ending** — achieved through greed or deception

The final outcome is determined entirely by **domain logic**, not UI code.

---

## ✨ Features

- Text-based RPG campaign with branching narrative
- XP and level-up system with animated feedback
- Event-driven reactions (rewards, UI effects)
- Clean separation of concerns (DDD)
- In-memory persistence (easy to extend)

---

## ▶️ How to Run

### Requirements

- PHP **8.1+**
- Composer

### Install & Run

```bash
composer install
php src/UI/cli.php
```

### ⚠️ Note:

On Windows, interactive input may not work reliably via `composer play`.
Running the script directly is recommended for full interactivity.

## 🎓 Academic Purpose

This project was created as part of a college assignment to demonstrate:

- domain events,
- aggregates and bounded contexts,
- separation of business logic from side effects,
- practical application of Domain-Driven Design principles.
