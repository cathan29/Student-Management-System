<?php
class DbHelper {
    private $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function query(string $sql, array $params = []): PDOStatement {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    public function fetchAll(string $sql, array $params = []): array {
        return $this->query($sql, $params)->fetchAll();
    }

    public function fetch(string $sql, array $params = []): ?array {
        $row = $this->query($sql, $params)->fetch();
        return $row === false ? null : $row;
    }

    public function insert(string $table, array $data) {
        $cols = array_keys($data);
        $ph = array_fill(0, count($data), '?');
        $sql = "INSERT INTO {$table} (" . implode(',', $cols) . ") VALUES (" . implode(',', $ph) . ")";
        $this->query($sql, array_values($data));
        return $this->pdo->lastInsertId();
    }

    public function update(string $table, array $data, array $where) {
        $set = implode(', ', array_map(fn($c) => "$c = ?", array_keys($data)));
        $whereClause = implode(' AND ', array_map(fn($c) => "$c = ?", array_keys($where)));
        $sql = "UPDATE {$table} SET {$set} WHERE {$whereClause}";
        return $this->query($sql, array_merge(array_values($data), array_values($where)));
    }

    public function delete(string $table, array $where) {
        $whereClause = implode(' AND ', array_map(fn($c) => "$c = ?", array_keys($where)));
        $sql = "DELETE FROM {$table} WHERE {$whereClause}";
        return $this->query($sql, array_values($where));
    }

    public function exists(string $table, string $column, $value): bool {
        $row = $this->fetch("SELECT COUNT(*) as cnt FROM {$table} WHERE {$column} = ?", [$value]);
        return (int)$row['cnt'] > 0;
    }

    public function paginate(string $table, array $searchCols = [], string $keyword = '', int $page = 1, int $perPage = 10, ?string $sort = null, string $dir = 'ASC'): array {
        $offset = ($page - 1) * $perPage;
        $params = [];
        $whereSql = '';

        if ($keyword !== '' && count($searchCols) > 0) {
            $likeParts = array_map(fn($c) => "$c LIKE ?", $searchCols);
            $whereSql = 'WHERE (' . implode(' OR ', $likeParts) . ')';
            foreach ($searchCols as $col) $params[] = "%$keyword%";
        }

        $orderSql = $sort ? "ORDER BY {$sort} " . (strtoupper($dir) === 'DESC' ? 'DESC' : 'ASC') : '';

        // 👇 FIXED PART: direct integers for LIMIT and OFFSET (no quotes, no placeholders)
        $dataSql = "SELECT * FROM {$table} {$whereSql} {$orderSql} LIMIT {$perPage} OFFSET {$offset}";

        $data = $this->fetchAll($dataSql, $params);

        $countSql = "SELECT COUNT(*) as total FROM {$table} {$whereSql}";
        $totalRow = $this->fetch($countSql, $params);
        $total = (int)$totalRow['total'];

        return [
            'data' => $data,
            'total' => $total,
            'per_page' => $perPage,
            'current_page' => $page,
            'last_page' => (int)ceil($total / $perPage)
        ];
    }
}
?>
