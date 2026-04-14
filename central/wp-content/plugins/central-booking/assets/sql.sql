SELECT r.* FROM wp_git_routes r
LEFT JOIN wp_git_meta tm ON (tm.meta_id = r.id AND tm.meta_type = 'route')
LEFT JOIN wp_git_locations lo ON lo.id = r.id_origin
LEFT JOIN wp_git_locations ld ON ld.id = r.id_destiny
WHERE 1=1 AND r.id_origin = 4 AND r.id_destiny = 4
ORDER BY r.id ASC