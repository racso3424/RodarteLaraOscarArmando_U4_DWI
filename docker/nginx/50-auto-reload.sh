#!/bin/sh
# Recarga Nginx cada 6 horas para tomar certificados renovados por Certbot.
(while :; do sleep 6h; nginx -s reload; done) &
