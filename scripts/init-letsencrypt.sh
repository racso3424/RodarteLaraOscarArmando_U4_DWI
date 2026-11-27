#!/bin/sh
# =============================================================
#  Obtiene un certificado REAL de Let's Encrypt para $DOMAIN.
#  Ejecutar en el servidor en la nube (con el dominio apuntando
#  a su IP pública y los puertos 80/443 abiertos):
#
#      sh scripts/init-letsencrypt.sh
# =============================================================
set -e
cd "$(dirname "$0")/.."

# Cargar variables del .env
set -a; . ./.env; set +a

if [ -z "$DOMAIN" ] || [ -z "$LETSENCRYPT_EMAIL" ]; then
  echo "Define DOMAIN y LETSENCRYPT_EMAIL en .env"; exit 1
fi

echo ">> Levantando la infraestructura (con certificado autofirmado temporal)..."
docker compose --profile prod up -d --build

echo ">> Eliminando el certificado autofirmado de ${DOMAIN}..."
docker compose run --rm --entrypoint "sh -c 'rm -rf /etc/letsencrypt/live/${DOMAIN} /etc/letsencrypt/archive/${DOMAIN} /etc/letsencrypt/renewal/${DOMAIN}.conf'" certbot

echo ">> Solicitando certificado a Let's Encrypt..."
docker compose run --rm --entrypoint "certbot certonly --webroot -w /var/www/certbot \
    -d ${DOMAIN} --email ${LETSENCRYPT_EMAIL} --rsa-key-size 4096 \
    --agree-tos --no-eff-email --non-interactive" certbot

echo ">> Recargando Nginx con el nuevo certificado..."
docker compose exec lb nginx -s reload

echo ">> Listo: https://${DOMAIN}"
