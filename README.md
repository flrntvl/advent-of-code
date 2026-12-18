# Advent of Code

My solutions to [Advent of Code](https://adventofcode.com), the yearly programming puzzle event.

> [!WARNING]
> **Spoilers ahead.** This repository contains full solutions. If you haven't solved a puzzle yet, try it on your own first: the fun of Advent of Code is in finding the solution, not in reading someone else's.
>
> Feel free to look around once you've given it a real try, to compare approaches or get unstuck. But please don't just copy these solutions to collect stars.

> [!NOTE]
> **About AI.** As the [Advent of Code FAQ](https://adventofcode.com/2026/about#faq_ai) puts it, "Advent of Code puzzles are designed to be interesting for humans to solve", so I try to keep the thinking on my side.
> While solving, I use AI as a tutor: to translate the puzzle text into French, to explain algorithmic concepts, and to give me hints when I'm stuck, rather than giving me the answer. I work out the algorithm step by step, and only move on once I understand why it works.
> Most of the time, I write the code myself and ask AI to refactor it, to make it cleaner and easier to read. On some days (e.g. Days 5 and 6), AI wrote it from the approach we worked out together.
> I'm not racing for stars: the goal is to get better at algorithms, and using resources such as the internet and AI as tutors is part of how I learn.
> I chose to work this way, and to be open and honest about it, because it is how developers work anyway: we rely on documentation, the internet and now AI, as long as we understand the code we ship.
> AI is also used around the puzzles: to set up the project (the Docker environment and the configuration of Composer, PHPUnit, PHPStan and PHP-CS-Fixer), to help fix PHPStan errors, and to write tests more easily, for example by turning the puzzle examples into test cases.
> Documentation such as this README is also written with AI, based on what I want to say and reviewed by me.

## Structure

Solutions are organized by year, then by language. Advent of Code puzzles are also a great way to discover a new language, so the repository is split by language from the start: PHP for now, other languages may follow over time.

```
2026/
└── php/
    ├── src/
    │   └── Day01/
    │       └── Solution.php
    └── tests/
        └── Day01/
            └── SolutionTest.php
```

Each day has a `Solution` class with one method per puzzle part, and a test class that checks them.

## 2026 · PHP

The only requirement is [Docker](https://www.docker.com): PHP 8.6 and Composer run in a container, nothing needs to be installed locally.

All commands are run from `2026/php/`.

### Setup

```sh
docker compose build
docker compose run --rm php composer install
```

### Tools

| Command | Description |
|---|---|
| `docker compose run --rm php composer test` | Run the tests ([PHPUnit](https://phpunit.de)) |
| `docker compose run --rm php composer stan` | Static analysis ([PHPStan](https://phpstan.org), max level) |
| `docker compose run --rm php composer cs` | Fix coding style ([PHP-CS-Fixer](https://cs.symfony.com), PER-CS) |

To run the tests of a single day, pass its folder:

```sh
docker compose run --rm php composer test -- tests/Day01
```

## Puzzle inputs

This repository does not include puzzle texts, examples or inputs, as requested by the [Advent of Code FAQ](https://adventofcode.com/2026/about#faq_copying):

> **Can I copy/redistribute part of Advent of Code?**
> Please don't. Advent of Code is free to *use*, not free to copy. If you're posting a code repository somewhere, please don't include parts of Advent of Code like the puzzle text or your inputs. If you're making a website, please don't make it look like Advent of Code or name it something similar.

To run the tests, add your own files next to each `Solution.php`:

- `input.txt`: your personal puzzle input
- `input-setup.txt`: extra personal values given in the puzzle text, when a part needs them (e.g. Day 6 part 2)
- `answers.txt`: your answers, one per line (part 1, then part 2)
- `example*.txt`: the examples from the puzzle description, each with an `*-answers.txt` file holding their expected results, one per line

Tests whose file is missing are skipped instead of failing.

### Why answers and examples are not versioned

Beyond what the FAQ asks, everything else coming from the puzzles is kept out of the repository too, so the tests contain no puzzle data at all:

- **Answers**, in `answers.txt`, even though they only match my own input.
- **Examples and their expected results**, in `example*.txt`, even though they can be read by anyone on the puzzle pages (except for part 2, which only shows up once part 1 is solved).

This choice was made after the first days had been pushed, so some of this data is still visible in the Git history, in the commits that came before:

- **Days 1 and 2**: answers, examples and their expected results.
- **Day 3**: only the expected results of the examples.

## Commit convention

Commits follow [Conventional Commits](https://www.conventionalcommits.org): `type(scope): description`.

- **type**: `feat` for a puzzle solution, `fix` for a correction, `refactor` for a code change with the same result, `test` for tests only, `docs` for documentation, `chore` for tooling and configuration
- **scope**: the year and language folder, e.g. `2026/php`; omitted for changes to the whole repository
- **description**: in English, imperative mood, lowercase, no final period

```
chore(2026/php): set up project with Docker, Composer and dev tools
feat(2026/php): solve day 01
docs: add commit convention to README
```
