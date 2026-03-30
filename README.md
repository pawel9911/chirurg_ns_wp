# Instrukcja instalacji WordPress (Docker)

Szybka konfiguracja lokalnego środowiska deweloperskiego.

## 1. Przygotowanie katalogu i plików
Wykonaj poniższe komendy w terminalu, aby utworzyć projekt:

```bash
mkdir nazwa_katalogu && cd nazwa_katalogu
```

## 2. Inicjalizacja Repo

```bash
git init
```

## 3. Konfiguracja środowiska
Skopiuj do katalogu głównego pliki:
- docker-compose.yml
- .gitignore


## 4. Pobieranie WordPressa
Pobierz najnowszą wersję po polsku:

```bash
wget https://pl.wordpress.org/latest-pl_PL.zip
```

## 5. Rozpakowanie i czyszczenie

```bash
unzip latest-pl_PL.zip
mv wordpress/* . && mv wordpress/.* . 2>/dev/null
rmdir wordpress
rm latest-pl_PL.zip
```

## 6. Uruchomienie kontenerów

```bash
docker-compose up -d
```

## 7. Instalacja w przeglądarce
Otwórz poniższy adres, aby dokończyć instalację:
http://localhost:8000/wp-admin/install.php

Uwaga: Jeśli strona główna zgłasza błąd połączenia w Chrome, użyj Firefoxa lub upewnij się, że adres zaczyna się od http://, a nie https://.