WITH elf_scores AS (
    SELECT
        e.workshop,
        e.name AS elf_name,
        SUM(p.quantity * p.quality_score) AS total_score,
        MAX(pd.produced_at) AS last_production_date
    FROM elves AS e
    INNER JOIN productions AS p
        ON p.elf_id = e.id
    INNER JOIN production_dates AS pd
        ON pd.production_id = p.id
    GROUP BY e.id, e.name, e.workshop
),
ranked_elfes AS (
    SELECT
        workshop,
        elf_name,
        total_score,
        last_production_date,
        ROW_NUMBER() OVER (
            PARTITION BY workshop
            ORDER BY total_score DESC, elf_name ASC
        ) AS position
    FROM elf_scores
)
SELECT
    workshop,
    elf_name,
    total_score,
    last_production_date
FROM ranked_elfes
WHERE position <= 3
ORDER BY workshop, position;

