#!/usr/bin/env bash

# Database credentials
DB_USER='pinnacle'
DB_PASS='pinnacle'
DB_NAME='kenkai'

# Backup directory
BACKUP_DIR='/var/www/getkenka/kenkai.vn/databases'
# Create backup filename with date and time
BACKUP_FILE="$BACKUP_DIR/kenkai_backup_$(date +%Y%m%d_%H%M%S).sql.gz"

# Ensure backup directory exists
mkdir -p $BACKUP_DIR

# Perform database backup
mysqldump -u$DB_USER -p$DB_PASS $DB_NAME | gzip > $BACKUP_FILE

# Check if backup was successful
if [ $? -eq 0 ]; then
    echo "Database backup completed successfully. Backup saved as $BACKUP_FILE"
else
    echo "Error: Database backup failed"
fi