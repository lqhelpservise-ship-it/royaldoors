# Gunicorn конфигурация для Django приложения
# Файл: gunicorn.conf.py

import multiprocessing

# Сервер настройки
bind = "127.0.0.1:8001"
workers = multiprocessing.cpu_count() * 2 + 1
worker_class = "sync"
worker_connections = 1000
max_requests = 1000
max_requests_jitter = 100
timeout = 30
keepalive = 2

# Логирование
accesslog = "logs/gunicorn-access.log"
errorlog = "logs/gunicorn-error.log"
loglevel = "info"
access_log_format = '%({x-forwarded-for}i)s %(l)s %(u)s %(t)s "%(r)s" %(s)s %(b)s "%(f)s" "%(a)s"'

# Процесс
name = "zamer_django"
user = None  # Установить нужного пользователя
group = None  # Установить нужную группу
pidfile = "logs/gunicorn.pid"
daemon = False

# Перезагрузка
reload = False
reload_engine = "auto"

# Безопасность
limit_request_line = 4096
limit_request_fields = 100
limit_request_field_size = 8190

# Преднастройка приложения
preload_app = True

def when_ready(server):
    """Вызывается когда сервер готов принимать запросы"""
    server.log.info("Zamer Django application ready to serve requests")

def worker_int(worker):
    """Вызывается когда воркер получает SIGINT или SIGQUIT"""
    worker.log.info("worker received INT or QUIT signal")

def pre_fork(server, worker):
    """Вызывается перед форком воркера"""
    server.log.info("Worker spawned (pid: %s)", worker.pid)

def post_fork(server, worker):
    """Вызывается после форка воркера"""
    server.log.info("Worker spawned (pid: %s)", worker.pid)