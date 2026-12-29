FROM postgres:16-alpine

LABEL org.opencontainers.image.title="docker-lab-postgres" \
      org.opencontainers.image.description="PostgreSQL 16 for the Docker Compose lab with an initial employees table" \
      org.opencontainers.image.source="https://github.com/D1nya09/docker-compose-training"

COPY init/ /docker-entrypoint-initdb.d/
RUN chmod 644 /docker-entrypoint-initdb.d/01_init.sql
