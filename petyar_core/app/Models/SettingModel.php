<?php
namespace App\Models;

class SettingModel
{
    public function __construct(private \PDO $pdo) {}

    public function all(): array
    {
        $out = [];
        foreach ($this->pdo->query("SELECT `key`,`value` FROM settings") as $r) $out[$r['key']] = $r['value'];
        return $out;
    }

    public function setMany(array $kv): void
    {
        foreach ($kv as $k => $v) {
            if (\Database::isMysql($this->pdo)) {
                $s = $this->pdo->prepare("INSERT INTO settings (`key`,`value`) VALUES (?,?) ON DUPLICATE KEY UPDATE `value`=VALUES(`value`)");
            } else {
                $s = $this->pdo->prepare("INSERT INTO settings (`key`,`value`) VALUES (?,?) ON CONFLICT(`key`) DO UPDATE SET `value`=excluded.value");
            }
            $s->execute([$k, $v === null ? null : (string)$v]);
        }
    }
}
