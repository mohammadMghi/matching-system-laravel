# About
If you want to compare two columns on large-scale data, you can do it by moving your data to Redis.
This approach helps you increase the speed of your operation because it runs the data in RAM and then flushes it back to your database.
If you want to look at a project that follows this scenario, this project is a good example.

This project contains a command called FetchPricesCommand, which represents fetching prices of BTCUSDT and ETHUSDT.
It creates 10,000 records in the database using a seeder. When you run the application command, it compares two columns inside the orders table.
To speed up the comparison operation, it loads the data from the database into RAM using Redis.
In OrderRepository, check the getOrders() function: it first checks the cache — if the data is already cached, it returns it; otherwise, it chunks the data in 5,000-record batches, carries it to Redis, and uses a pipeline to run commands without blocking each other.

### Run : 
1 . Config your database inside .env file be sure your project is connected to Redis

2. Run migration
```
    php artisan:migration
```

3. Run seed
```
    php artisan db:seed
```

4. Run command
```
    php artisan run:application
```
