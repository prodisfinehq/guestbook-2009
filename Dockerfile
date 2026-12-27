FROM php:latest
WORKDIR /app
# vendor/ comes from the laptop of whoever builds this
COPY . .
EXPOSE 8000
CMD ["php", "-S", "0.0.0.0:8000", "-t", "public"]
