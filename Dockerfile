FROM php:8.3-cli

# Install SQLite extension
RUN apt-get update && apt-get install -y \
    libsqlite3-dev \
    && docker-php-ext-install pdo_sqlite \
    && rm -rf /var/lib/apt/lists/*

# Set working directory
WORKDIR /app

# Copy application files
COPY . .

# Create storage directories
RUN mkdir -p /app/storage/database /app/storage/logs /app/uploads \
    && chmod -R 755 /app/storage /app/uploads

# Expose port
EXPOSE 8080

# Start PHP built-in server
CMD ["php", "-S", "0.0.0.0:8080", "-t", "public/"]
