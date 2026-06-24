# API design

REST contract for the planned HTTP layer. The core in `src/` already computes
health, risk ranking and burndown; these endpoints wire it to storage.

## Project health

### `GET /api/projects/{id}/health`
```json
// 200
{
  "percent_complete": 0.40,
  "percent_time_elapsed": 0.80,
  "status": "off_track",
  "color": "red"
}
```

## Risk register

### `GET /api/projects/{id}/risks`
Ranked by severity (probability × impact), highest first.

```json
// 200
[
  { "title": "Vendor API delay", "probability": 5, "impact": 5, "score": 25, "severity": "critical" },
  { "title": "Scope creep",       "probability": 3, "impact": 4, "score": 12, "severity": "high" }
]
```

## Burndown

### `GET /api/projects/{id}/burndown`
```json
// 200
{
  "ideal":  [100, 90, 80, 70, 60, 50, 40, 30, 20, 10, 0],
  "actual": [100, 95, 90, 85, 78, 70],
  "projected_completion_day": 16.67,
  "on_track": false
}
```

## Admin (authenticated)

| Method | Path | Purpose |
|---|---|---|
| POST | `/api/projects` | Create a project |
| POST | `/api/projects/{id}/risks` | Add a risk |
| POST | `/api/projects/{id}/snapshots` | Record a daily remaining-scope snapshot |
| POST | `/api/projects/{id}/milestones` | Add a milestone |
