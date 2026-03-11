#!/bin/bash

# Création du dossier de backup s'il n'existe pas
BACKUP_DIR="/var/backups/$(date +'%Y-%m-%d')"
mkdir -p "$BACKUP_DIR"

# Dossier pour centraliser tous les logs
GLOBAL_LOG_DIR="/var/log/backup"
mkdir -p "$GLOBAL_LOG_DIR"
GLOBAL_LOG_FILE="$GLOBAL_LOG_DIR/backup_global.log"

# Fichier de log spécifique à cette sauvegarde
LOG_FILE="$BACKUP_DIR/backup_log_$(date +'%Y-%m-%d_%H-%M-%S').txt"

# Fonction de journalisation
log() {
    local message="$1"
    echo "$(date '+%Y-%m-%d %H:%M:%S') - $message" | tee -a "$LOG_FILE" | tee -a "$GLOBAL_LOG_FILE"
}

# Début du backup
log "Début du processus de backup"

# Backup des bases de données
DATABASES=("edabk" "iasoft")

for DB in "${DATABASES[@]}"; do
    DB_BACKUP_FILE="$BACKUP_DIR/${DB}_$(date +'%Y-%m-%d_%H-%M-%S').sql"
    log "Sauvegarde de la base de données $DB"
    mysqldump -u root "$DB" > "$DB_BACKUP_FILE"
    
    if [ $? -eq 0 ]; then
        log "Sauvegarde de $DB réussie"
        gzip "$DB_BACKUP_FILE"
        log "Compression de $DB_BACKUP_FILE terminée"
    else
        log "ERREUR : Échec de la sauvegarde de $DB"
    fi
done

# Backup du répertoire HTML
HTML_DIR="/var/www/html"
HTML_BACKUP_FILE="$BACKUP_DIR/html_$(date +'%Y-%m-%d_%H-%M-%S').tar.gz"

log "Début de la sauvegarde du répertoire HTML"
tar -czvf "$HTML_BACKUP_FILE" "$HTML_DIR"

if [ $? -eq 0 ]; then
    log "Sauvegarde du répertoire HTML réussie"
else
    log "ERREUR : Échec de la sauvegarde du répertoire HTML"
fi

# Fin du backup
log "Processus de backup terminé"

# Suppression des backups de plus de 15 jours
find /var/backups/ -type d -mtime +15 -exec rm -rf {} \;
log "Nettoyage des anciens backups terminé"

exit 0
