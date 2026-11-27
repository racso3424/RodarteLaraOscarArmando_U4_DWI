# =============================================================
#  BALANCEADOR DE CARGAS + TERMINACIÓN SSL - Nginx
# =============================================================
FROM nginx:1.27-alpine

RUN apk add --no-cache openssl

# Plantilla: Nginx sustituye ${DOMAIN} y ${HTTPS_PORT} al iniciar
COPY docker/nginx/templates/ /etc/nginx/templates/
COPY docker/nginx/40-generate-selfsigned.sh /docker-entrypoint.d/40-generate-selfsigned.sh
COPY docker/nginx/50-auto-reload.sh         /docker-entrypoint.d/50-auto-reload.sh
RUN sed -i 's/\r$//' /docker-entrypoint.d/*.sh && chmod +x /docker-entrypoint.d/*.sh \
 && rm -f /etc/nginx/conf.d/default.conf \
 && mkdir -p /var/www/certbot

EXPOSE 80 443
