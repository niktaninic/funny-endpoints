# funny-endpoints

dumb little json apis on https://nikt.cloud/api/v1/ · no database, no auth, no nothing

| endpoint | what | params |
|---|---|---|
| [`/api/v1/deploy/`](https://nikt.cloud/api/v1/deploy/) | should you deploy right now | `?tz=Europe/London` |
| [`/api/v1/excuse/`](https://nikt.cloud/api/v1/excuse/) | random sysadmin excuse | `?id=7` · `?today` |
| [`/api/v1/coffee/`](https://nikt.cloud/api/v1/coffee/) | always 418, it's a teapot | |
| [`/api/v1/baguette/`](https://nikt.cloud/api/v1/baguette/) | baguette of the day | `?date=2027-04-01` |
| [`/api/v1/weekend/`](https://nikt.cloud/api/v1/weekend/) | how long until the weekend | `?tz=Europe/London` |

```
$ curl -s https://nikt.cloud/api/v1/deploy/
{"deploy":false,"reason":"it's friday, go home","time":"2026-12-25T16:20:00+01:00","tz":"Europe/Warsaw"}

$ curl -s https://nikt.cloud/api/v1/excuse/
{"id":0,"excuse":"it's dns. it's always dns"}
```

* every endpoint is just one `index.php` in its own folder, drop it on any php server
* cors is open, use it wherever
* want more excuses? open a pr
* there's also [teto word of the day](https://github.com/niktaninic/teto-word-of-the-day)
