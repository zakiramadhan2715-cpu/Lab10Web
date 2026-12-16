#!/usr/bin/env bash
# Pengujian otomatis API Praktikum 12 memakai curl.
# Pemakaian: bash tests/api_test.sh http://localhost/lab10_php_oop EMAIL PASSWORD
# Akun harus sudah terdaftar (lewat /auth/register). Data uji dibuat lalu dihapus kembali.
BASE="${1:-http://localhost/lab10_php_oop}"
EMAIL="${2:?email akun uji}"
PASS="${3:?password akun uji}"
API="$BASE/api/artikel.php"
JAR="$(mktemp)"; trap 'rm -f "$JAR"' EXIT
ok=0; bad=0

# cek NAMA STATUS_DIHARAPKAN STATUS_ASLI [teks_yang_harus_ada_di_body] [body]
cek() {
  local nama="$1" exp="$2" got="$3" needle="$4" body="$5"
  if [ "$exp" = "$got" ] && { [ -z "$needle" ] || printf '%s' "$body" | grep -q -- "$needle"; }; then
    printf 'PASS  %-52s HTTP %s\n' "$nama" "$got"; ok=$((ok+1))
  else
    printf 'FAIL  %-52s diharapkan %s, dapat %s | %s\n' "$nama" "$exp" "$got" "$body"; bad=$((bad+1))
  fi
}
# req METHOD URL [json] [csrf]  -> set $CODE dan $BODY
req() {
  local m="$1" u="$2" d="$3" t="$4" out
  local args=(-s -b "$JAR" -c "$JAR" -X "$m" -w $'\n%{http_code}' -H 'Accept: application/json')
  [ -n "$d" ] && args+=(-H 'Content-Type: application/json' -d "$d")
  [ -n "$t" ] && args+=(-H "X-CSRF-Token: $t")
  out="$(curl "${args[@]}" "$u")"; CODE="${out##*$'\n'}"; BODY="${out%$'\n'*}"
}

echo "== Tanpa login =="
req GET "$API";                                   cek "GET daftar artikel (publik)" 200 "$CODE" '"success":true' "$BODY"
req POST "$API" '{"judul":"x","isi":"y"}';        cek "POST tanpa login -> 401 JSON" 401 "$CODE" 'login' "$BODY"
req PUT "$API?id=1" '{"judul":"x","isi":"y"}';    cek "PUT tanpa login -> 401" 401 "$CODE" '' "$BODY"
req DELETE "$API?id=1";                           cek "DELETE tanpa login -> 401" 401 "$CODE" '' "$BODY"
req OPTIONS "$API";                               cek "Method tidak didukung -> 405" 405 "$CODE" 'tidak diizinkan' "$BODY"

echo "== Login =="
LP="$(curl -s -c "$JAR" -b "$JAR" "$BASE/auth/login")"
LT="$(printf '%s' "$LP" | grep -o 'name="csrf" value="[^"]*"' | head -1 | sed 's/.*value="//;s/"//')"
curl -s -o /dev/null -c "$JAR" -b "$JAR" --data-urlencode "csrf=$LT" --data-urlencode "email=$EMAIL" --data-urlencode "password=$PASS" "$BASE/auth/login"
DP="$(curl -s -c "$JAR" -b "$JAR" "$BASE/artikel/api-demo")"
TOKEN="$(printf '%s' "$DP" | grep -o 'data-csrf="[^"]*"' | sed 's/data-csrf="//;s/"//')"
[ -n "$TOKEN" ] && echo "login berhasil, token CSRF diperoleh" || { echo "login GAGAL, hentikan"; exit 1; }

echo "== Validasi dan keamanan (sudah login) =="
req POST "$API" '{"judul":"x","isi":"y"}';                         cek "POST tanpa token CSRF -> 403" 403 "$CODE" 'CSRF' "$BODY"
req POST "$API" '{"judul":"","isi":"y"}' "$TOKEN";                 cek "POST judul kosong -> 400" 400 "$CODE" 'wajib' "$BODY"
req POST "$API" '{"isi":"y"}' "$TOKEN";                            cek "POST tanpa field judul -> 400" 400 "$CODE" 'wajib' "$BODY"
req POST "$API" '{"judul":"  ","isi":"y"}' "$TOKEN";               cek "POST judul spasi saja -> 400" 400 "$CODE" 'wajib' "$BODY"
req POST "$API" 'bukan json' "$TOKEN";                             cek "POST body bukan JSON -> 400" 400 "$CODE" 'JSON' "$BODY"
req POST "$API" '{"judul":["a"],"isi":"y"}' "$TOKEN";              cek "POST judul bukan string -> 400" 400 "$CODE" 'teks' "$BODY"
LONG="$(printf 'a%.0s' $(seq 1 151))"
req POST "$API" "{\"judul\":\"$LONG\",\"isi\":\"y\"}" "$TOKEN";    cek "POST judul > 150 karakter -> 400" 400 "$CODE" '150' "$BODY"

echo "== CRUD =="
req POST "$API" '{"judul":"Uji <b>HTML</b> & \"kutip\"","isi":"<script>alert(1)</script>"}' "$TOKEN"
cek "POST valid -> 201" 201 "$CODE" '"id"' "$BODY"
ID="$(printf '%s' "$BODY" | grep -o '"id":[0-9]*' | head -1 | cut -d: -f2)"
req GET "$API?id=$ID";                                             cek "GET satu artikel" 200 "$CODE" '<script>' "$BODY"
req GET "$API?id=abc";                                             cek "GET id tidak valid -> 400" 400 "$CODE" 'ID tidak valid' "$BODY"
req GET "$API?id=99999999";                                        cek "GET id tidak ada -> 404" 404 "$CODE" '' "$BODY"
req PATCH "$API?id=$ID" '{"judul":"Judul baru"}' "$TOKEN";         cek "PATCH sebagian -> 200" 200 "$CODE" 'Judul baru' "$BODY"
req PATCH "$API?id=$ID" '{}' "$TOKEN";                             cek "PATCH tanpa field -> 400" 400 "$CODE" '' "$BODY"
req PUT "$API?id=$ID" '{"judul":"Hanya judul"}' "$TOKEN";          cek "PUT tanpa isi -> 400" 400 "$CODE" '' "$BODY"
req PUT "$API?id=$ID" '{"judul":"Diganti","isi":"Isi diganti"}' "$TOKEN"; cek "PUT lengkap -> 200" 200 "$CODE" 'Isi diganti' "$BODY"
req PUT "$API?id=99999999" '{"judul":"a","isi":"b"}' "$TOKEN";     cek "PUT id tidak ada -> 404" 404 "$CODE" '' "$BODY"
req DELETE "$API" "" "$TOKEN";                                     cek "DELETE tanpa id -> 400" 400 "$CODE" 'ID tidak valid' "$BODY"
req DELETE "$API?id=0" "" "$TOKEN";                                cek "DELETE id 0 -> 400" 400 "$CODE" '' "$BODY"
req DELETE "$API?id=$ID" "" "$TOKEN";                              cek "DELETE valid -> 200" 200 "$CODE" 'dihapus' "$BODY"
req DELETE "$API?id=$ID" "" "$TOKEN";                              cek "DELETE ulang -> 404" 404 "$CODE" '' "$BODY"

echo; echo "Hasil: $ok lulus, $bad gagal"; [ "$bad" -eq 0 ]
