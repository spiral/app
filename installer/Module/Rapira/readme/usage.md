### Rapira HTTP server

To start HTTP server using Rapira, run the following command in your project directory:

```bash
./rapira serve rapira.toml
```

Once the server is running, you can access your application in a web browser by going to the following
URL: http://127.0.0.1:8080.

`composer serve:dev` starts the server with development settings. Unlike RoadRunner, Rapira does not start
[Buggregator Trap](https://github.com/buggregator/trap) for it: run `vendor/bin/trap --ui=5007` in another terminal
to see the dumps and logs.

> **Note**:
> For more information on how to use Rapira, please consult the [official documentation](https://rapira.rs/docs/).
