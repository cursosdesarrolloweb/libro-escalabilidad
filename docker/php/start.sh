#!/bin/sh
# En Linux, PHP escribe los archivos con el usuario al que pertenece la carpeta del proyecto.
owner=$(stat -c %u /var/www/html)
if [ "$owner" -ne 0 ]; then
    usermod -o -u "$owner" app
fi
chown app /home/app

if [ $# -eq 0 ]; then
    exec php-fpm
fi

exec setpriv --reuid=app --regid=app --init-groups env HOME=/home/app "$@"
