<?php
// Halaman CRUD otomatis: kolom tabel dibaca dari database (SHOW COLUMNS),
// sehingga cocok dengan struktur tabel artikel/kategori milik Anda.
class Crud
{
    const TABLES = ["artikel" => "Artikel", "kategori" => "Kategori"];

    private static function h($s)
    {
        return htmlspecialchars((string) $s, ENT_QUOTES, "UTF-8");
    }

    private static function pk($cols)
    {
        foreach ($cols as $c) {
            if ($c["Key"] === "PRI") {
                return $c["Field"];
            }
        }
        return $cols[0]["Field"];
    }

    private static function isAuto($c)
    {
        return stripos($c["Extra"], "auto_increment") !== false
            || stripos((string) $c["Default"], "current_timestamp") !== false
            || stripos($c["Extra"], "generated") !== false;
    }

    // Kolom yang mengacu ke tabel kategori (id_kategori / kategori_id)
    private static function isKategoriFk($table, $c)
    {
        return $table !== "kategori" && preg_match('/^(id_)?kategori(_id)?$/', $c["Field"]);
    }

    public static function index($table)
    {
        $db = new Database();
        $cols = $db->columns($table);
        $pk = self::pk($cols);
        $rows = $db->getAll($table, "`$pk` DESC");
        $judul = self::TABLES[$table];
        $login = Auth::check();
        echo "<h2>Daftar " . self::h($judul) . "</h2>";
        if ($login) {
            echo '<p><a href="' . BASE_URL . "/$table/tambah\">+ Tambah " . self::h($judul) . "</a></p>";
        }
        echo "<table><tr>";
        foreach ($cols as $c) {
            echo "<th>" . self::h($c["Field"]) . "</th>";
        }
        if ($login) {
            echo "<th>Aksi</th>";
        }
        echo "</tr>";
        foreach ($rows as $r) {
            echo "<tr>";
            foreach ($cols as $c) {
                $v = (string) $r[$c["Field"]];
                echo "<td>" . self::h(mb_strimwidth($v, 0, 80, "...")) . "</td>";
            }
            if ($login) {
                $id = self::h($r[$pk]);
                echo '<td><a href="' . BASE_URL . "/$table/ubah?id=$id\">Ubah</a> ";
                echo '<form method="post" action="' . BASE_URL . "/$table/hapus\" style=\"display:inline\" onsubmit=\"return confirm('Hapus data ini?')\">";
                echo '<input type="hidden" name="id" value="' . $id . '">';
                echo '<input type="hidden" name="csrf" value="' . Auth::csrfToken() . '">';
                echo '<button type="submit" style="margin:0;padding:2px 8px">Hapus</button></form></td>';
            }
            echo "</tr>";
        }
        if (!$rows) {
            echo '<tr><td colspan="' . (count($cols) + 1) . '">Belum ada data.</td></tr>';
        }
        echo "</table>";
    }

    // $id = null -> tambah, selain itu -> ubah
    public static function form($table, $id = null)
    {
        $db = new Database();
        $cols = $db->columns($table);
        $pk = self::pk($cols);
        $judul = self::TABLES[$table];
        $row = null;

        if ($id !== null) {
            $row = $db->findRow($table, $pk, $id);
            if (!$row) {
                http_response_code(404);
                echo "<h2>404 - Data tidak ditemukan</h2>";
                return;
            }
        }

        $pesan = "";
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $data = [];
            foreach ($cols as $c) {
                if (self::isAuto($c)) {
                    continue;
                }
                $f = $c["Field"];
                $v = trim($_POST["f"][$f] ?? "");
                if ($v === "") {
                    if ($c["Null"] === "YES") {
                        $v = null;
                    } elseif ($c["Default"] !== null && $id === null) {
                        continue; // pakai default database
                    } else {
                        $pesan = "Kolom '$f' wajib diisi.";
                        break;
                    }
                }
                $data[$f] = $v;
            }
            if ($pesan === "") {
                try {
                    $ok = $id === null
                        ? $db->insertRow($table, $data)
                        : $db->updateRow($table, $pk, $id, $data);
                    if ($ok) {
                        header("Location: " . BASE_URL . "/$table/index");
                        exit;
                    }
                    $pesan = "Gagal menyimpan data.";
                } catch (Throwable $e) {
                    error_log($e->getMessage());
                    $pesan = "Gagal menyimpan data. Periksa isian Anda.";
                }
            }
            $row = $_POST["f"] ?? [];
        }

        echo "<h2>" . ($id === null ? "Tambah " : "Ubah ") . self::h($judul) . "</h2>";
        echo '<p class="pesan">' . self::h($pesan) . "</p>";
        echo '<form method="post">';
        foreach ($cols as $c) {
            if (self::isAuto($c)) {
                continue;
            }
            $f = $c["Field"];
            $val = $row[$f] ?? "";
            $type = strtolower($c["Type"]);
            $req = ($c["Null"] === "NO" && $c["Default"] === null) ? " required" : "";
            $name = 'name="f[' . self::h($f) . ']"';
            echo "<label>" . self::h(ucfirst($f)) . "</label>";

            if (self::isKategoriFk($table, $c)) {
                $kcols = $db->columns("kategori");
                $kpk = self::pk($kcols);
                $label = $kpk;
                foreach ($kcols as $kc) {
                    if ($kc["Field"] !== $kpk) {
                        $label = $kc["Field"];
                        break;
                    }
                }
                echo "<select $name$req style=\"padding:8px;min-width:200px\"><option value=\"\">-- pilih --</option>";
                foreach ($db->getAll("kategori", "`$kpk` ASC") as $k) {
                    $sel = ((string) $k[$kpk] === (string) $val) ? " selected" : "";
                    echo '<option value="' . self::h($k[$kpk]) . "\"$sel>" . self::h($k[$label]) . "</option>";
                }
                echo "</select>";
            } elseif (preg_match("/text/", $type)) {
                echo "<textarea $name rows=\"6\"$req>" . self::h($val) . "</textarea>";
            } elseif (preg_match("/^enum\((.*)\)$/", $type, $m)) {
                echo "<select $name$req style=\"padding:8px\">";
                foreach (str_getcsv($m[1], ",", "'") as $opt) {
                    $sel = ($opt === (string) $val) ? " selected" : "";
                    echo '<option value="' . self::h($opt) . "\"$sel>" . self::h($opt) . "</option>";
                }
                echo "</select>";
            } else {
                $in = "text";
                if (preg_match("/int|decimal|float|double/", $type)) {
                    $in = "number\" step=\"any";
                } elseif ($type === "date") {
                    $in = "date";
                }
                echo "<input type=\"$in\" $name value=\"" . self::h($val) . "\"$req>";
            }
        }
        echo '<button type="submit">Simpan</button></form>';
        echo '<p><a href="' . BASE_URL . "/$table/index\">&laquo; Kembali</a></p>";
    }

    public static function hapus($table)
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST" || !Auth::verifyCsrf($_POST["csrf"] ?? "")) {
            http_response_code(400);
            echo "<h2>400 - Permintaan tidak valid</h2>";
            return;
        }
        $db = new Database();
        $pk = self::pk($db->columns($table));
        try {
            $db->deleteRow($table, $pk, $_POST["id"] ?? "");
        } catch (Throwable $e) {
            error_log($e->getMessage());
            echo "<h2>Data tidak dapat dihapus (masih dipakai data lain).</h2>";
            echo '<p><a href="' . BASE_URL . "/$table/index\">Kembali</a></p>";
            return;
        }
        header("Location: " . BASE_URL . "/$table/index");
        exit;
    }
}
