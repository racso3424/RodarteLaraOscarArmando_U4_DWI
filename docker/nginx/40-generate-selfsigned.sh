#!/bin/sh
# Genera un certificado autofirmado si todavía no existe uno (p. ej. de Let's Encrypt).
# Así Nginx siempre puede arrancar con HTTPS, incluso en entorno local.
set -e
CERT_DIR="/etc/letsencrypt/live/${DOMAIN}"

if [ ! -f "${CERT_DIR}/fullchain.pem" ]; then
    echo "[ssl] No existe certificado para ${DOMAIN}; generando uno autofirmado..."
    mkdir -p "${CERT_DIR}"
    openssl req -x509 -nodes -newkey rsa:2048 -days 365 \
        -keyout "${CERT_DIR}/privkey.pem" \
        -out    "${CERT_DIR}/fullchain.pem" \
        -subj   "/C=MX/O=Biblioteca DWI/CN=${DOMAIN}" \
        -addext "subjectAltName=DNS:${DOMAIN},DNS:localhost,IP:127.0.0.1"
else
    echo "[ssl] Certificado encontrado para ${DOMAIN}."
fi
