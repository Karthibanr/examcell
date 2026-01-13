DATE=$(date +%F_%H-%M)
REMOTE_DB_HOST="192.168.1.6"
REMOTE_DB_HOST2="192.168.1.2"
REMOTE_DB_USER="root"
REMOTE_DB_PASS="2727$!3T714o"
LOG_FILE="/var/dummy/db_backup.log"
ERROR_FILE="/var/dummy/db_error.log"

REMOTE_DB_NAME="siet_coe_new"
BACKUP_FILE="siet_coe_new_$(date +%F_%H-%M).sql"
mysqldump -h "$REMOTE_DB_HOST" -u "$REMOTE_DB_USER" --password='2727$!3T714o' "$REMOTE_DB_NAME" > /media/user/Backups/backup/coe/"$BACKUP_FILE" 2> /tmp/db_error.log
#mv /var/dummy/"${BACKUP_FILE}" "/media/user/Backups/backup/coe/"
if [ $? -ne 0 ]; then
  echo "$(date): ERROR - Backup failed for ${BACKUP_FILE}" >> "$ERROR_FILE"
  echo "Error message:" >> "$ERROR_FILE"
  cat /tmp/db_error.log >> "$ERROR_FILE"
  echo " " >> "$ERROR_FILE"
else
  echo "$(date): Backup completed: ${BACKUP_FILE}" >> "$LOG_FILE"
fi


REMOTE_DB_NAME="archive_siet"
BACKUP_FILE="archive_siet_$(date +%F_%H-%M).sql"
mysqldump -h "$REMOTE_DB_HOST" -u "$REMOTE_DB_USER" --password='2727$!3T714o' "$REMOTE_DB_NAME" > /media/user/Backups/backup/coe/"$BACKUP_FILE" 2> /tmp/db_error.log
#mv /var/dummy/"${BACKUP_FILE}" "/media/user/Backups/backup/coe/"
if [ $? -ne 0 ]; then
  echo "$(date): ERROR - Backup failed for ${BACKUP_FILE}" >> "$ERROR_FILE"
  echo "Error message:" >> "$ERROR_FILE"
  cat /tmp/db_error.log >> "$ERROR_FILE"
  echo " " >> "$ERROR_FILE"
else
  echo "$(date): Backup completed: ${BACKUP_FILE}" >> "$LOG_FILE"
fi


REMOTE_DB_NAME="SIET_LMS"
BACKUP_FILE="siet_lms_$(date +%F_%H-%M).sql"
mysqldump -h "$REMOTE_DB_HOST2" -u "$REMOTE_DB_USER" --password='2727$!3T714o' "$REMOTE_DB_NAME" > /media/user/Backups/backup/lms/"$BACKUP_FILE" 2> /tmp/db_error.log
#mv /var/dummy/"${BACKUP_FILE}" "/media/user/Backups/backup/lms/"
if [ $? -ne 0 ]; then
  echo "$(date): ERROR - Backup failed for ${BACKUP_FILE}" >> "$ERROR_FILE"
  echo "Error message:" >> "$ERROR_FILE"
  cat /tmp/db_error.log >> "$ERROR_FILE"
  echo " " >> "$ERROR_FILE"
else
  echo "$(date): Backup completed: ${BACKUP_FILE}" >> "$LOG_FILE"
fi


find "/media/user/Backups/backup/coe/" -type f -mtime +30 -delete
find "/media/user/Backups/backup/lms/" -type f -mtime +30 -delete
