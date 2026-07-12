<?php

declare(strict_types=1);

$root = dirname(__DIR__);
$errors = [];

$catalogPath = $root.'/.agent/catalog.json';
$catalog = json_decode((string) file_get_contents($catalogPath), true, 512, JSON_THROW_ON_ERROR);
$skills = $catalog['skills'] ?? [];

foreach ($skills as $id => $relativePath) {
    if (! is_file($root.'/'.$relativePath)) {
        $errors[] = "catalog skill {$id} points to missing {$relativePath}";
    }
}

foreach (($catalog['workflows'] ?? []) as $id => $relativePath) {
    if (! is_file($root.'/'.$relativePath)) {
        $errors[] = "catalog workflow {$id} points to missing {$relativePath}";
    }
}

$actualSkills = glob($root.'/.agent/skills/*.md') ?: [];
foreach ($actualSkills as $skillPath) {
    $id = basename($skillPath, '.md');
    if (! isset($skills[$id])) {
        $errors[] = "skill {$id} is not registered in catalog";
    }
}

$taskFiles = glob($root.'/backlog/tasks/*/*.md') ?: [];
$epicIds = array_map(
    static fn (string $path): string => basename($path, '.md'),
    glob($root.'/backlog/epics/EPIC-*.md') ?: [],
);
foreach ($taskFiles as $taskPath) {
    $content = (string) file_get_contents($taskPath);
    $relative = substr($taskPath, strlen($root) + 1);

    foreach (['id', 'status', 'skill', 'dependencies', 'required_docs', 'evidence', 'scope', 'acceptance', 'evidence_required'] as $field) {
        if (! preg_match('/^\s{2}'.$field.':/m', $content)) {
            $errors[] = "{$relative} is missing task field {$field}";
        }
    }

    if (preg_match('/^\s{2}skill:\s*([a-z0-9-]+)/m', $content, $match) && ! isset($skills[$match[1]])) {
        $errors[] = "{$relative} uses unknown skill {$match[1]}";
    }

    if (preg_match('/^\s{2}status:\s*([A-Z-]+)/m', $content, $match)
        && ! in_array($match[1], $catalog['task_statuses'] ?? [], true)) {
        $errors[] = "{$relative} uses invalid status {$match[1]}";
    }

    if (preg_match('/^\s{2}epic:\s*([A-Za-z0-9-]+)/m', $content, $match) && ! in_array($match[1], $epicIds, true)) {
        $errors[] = "{$relative} references unknown epic {$match[1]}";
    }

    if (preg_match('/^\s{2}reviewers:\s*\[([^]]*)]/m', $content, $match)) {
        foreach (array_filter(array_map('trim', explode(',', $match[1]))) as $reviewer) {
            if (! isset($skills[$reviewer])) {
                $errors[] = "{$relative} uses unknown reviewer {$reviewer}";
            }
        }
    }

    if (preg_match_all('/^\s{4}-\s+(docs\/[^\s]+\.md)$/m', $content, $matches)) {
        foreach ($matches[1] as $requiredDoc) {
            if (! is_file($root.'/'.$requiredDoc)) {
                $errors[] = "{$relative} references missing {$requiredDoc}";
            }
        }
    }
}

if ($errors !== []) {
    fwrite(STDERR, "Agentic base validation failed:\n- ".implode("\n- ", $errors)."\n");
    exit(1);
}

printf(
    "Agentic base valid: %d skills, %d workflows, %d tasks.\n",
    count($skills),
    count($catalog['workflows'] ?? []),
    count($taskFiles),
);
