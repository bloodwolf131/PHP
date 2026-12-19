<?php
declare(strict_types=1);

/**
 * Консольная игра «Глухая бабушка».
 * Бабушка слышит только фразы, заканчивающиеся восклицательным знаком.
 * Для выхода нужно три раза подряд прокричать «ПОКА!».
 */
$byeCount = 0;

function readLineFromConsole(): ?string
{
    $line = fgets(STDIN);
    return $line === false ? null : trim($line);
}

echo "Бабушка: АСЬ? ГОВОРИ ГРОМЧЕ, ВНУЧЕК!\n";

while (($phrase = readLineFromConsole()) !== null) {
    if ($phrase === '') {
        echo "АСЬ? ГОВОРИ ГРОМЧЕ, ВНУЧЕК!\n";
        $byeCount = 0;
        continue;
    }

    if ($phrase === 'ПОКА!') {
        $byeCount++;
        if ($byeCount >= 3) {
            echo "ДО СВИДАНИЯ, МИЛЫЙ!\n";
            break;
        }
    } else {
        $byeCount = 0;
    }

    if (str_ends_with($phrase, '!')) {
        echo 'НЕТ, НИ РАЗУ С ' . random_int(1930, 1950) . " ГОДА!\n";
    } else {
        echo "АСЬ? ГОВОРИ ГРОМЧЕ, ВНУЧЕК!\n";
    }
}
