<?php
/* Writes the whole database as a MySQL file that phpMyAdmin can import */
function sql_quote($v): string {
    if ($v === null) return 'NULL';
    if (is_int($v)) return (string)$v;
    return "'" . strtr((string)$v, ['\\' => '\\\\', "'" => "\\'", "\n" => '\\n', "\r" => '\\r', "\0" => '\\0', "\x1a" => '\\Z']) . "'";
}
function sql_export(callable $write, bool $drop, array $skip = []): void {
    $write("SET NAMES utf8mb4;\nSET SQL_MODE='NO_AUTO_VALUE_ON_ZERO';\n\n");
    foreach (array_keys(table_defs()) as $t) {
        if (!table_ready($t)) $skip[] = $t; // not imported yet
        if ($drop) $write("DROP TABLE IF EXISTS $t;\n");
        $write(create_table_sql($t) . ";\n");
        if (!in_array($t, $skip, true)) {
            $cols = array_keys(table_defs()[$t]); $buf = [];
            $flush = function () use (&$buf, $t, $cols, $write) { if ($buf) $write("INSERT INTO $t (" . implode(',', $cols) . ") VALUES\n" . implode(",\n", $buf) . ";\n"); $buf = []; };
            foreach (db()->query('SELECT ' . implode(',', $cols) . " FROM $t") as $r) { $buf[] = '(' . implode(',', array_map('sql_quote', array_values($r))) . ')'; if (count($buf) >= 100) $flush(); }
            $flush();
        }
        $write("\n");
    }
}
