FROM mysql:8.4.10
COPY ./init ./docker-entrypoint-initdb.d
COPY ./config.cnf /etc/mysql/conf.d/config.cnf
