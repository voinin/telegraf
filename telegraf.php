<?php
declare(strict_types=1);
    $textStorage = [];
    function add (string $title, string $text, array &$textStorage)
    {
        $textStorage[] = [
            'title' => $title,
            'text' => $text
        ];

    }
    function remove (int $textStorageNumber, array &$textStorage)
    {
        if(isset($textStorage[$textStorageNumber]))
        {
            unset($textStorage[$textStorageNumber]);
            return true;
        }
        return false;
    }
    function edit(int $textStorageNumber, array &$textStorage, string $title, string $text)
    {
        if(isset($textStorage[$textStorageNumber]))
        {
            $textStorage[$textStorageNumber] = [
                'title' => $title,
                'text' => $text
            ];
            return true;
        }
        return false;
    }
    add("Любовь", "Масленникова Антонина Михайловна", $textStorage);
    add("Мать", "Голосова Дарья Николаевна", $textStorage);
    print_r($textStorage);
    remove(0, $textStorage );
    remove(5, $textStorage );
    print_r($textStorage);
    edit(1, $textStorage, "Бабушка", "Голосова Дарья Николаевна");
    print_r($textStorage);
    edit(3, $textStorage, "Бабушка", "Голосова Дарья Николаевна");
