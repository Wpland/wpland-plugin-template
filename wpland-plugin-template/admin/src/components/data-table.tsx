import { useMemo, useState } from "react";
import { Input } from "@/components/ui/input";
import { Button } from "@/components/ui/button";
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from "@/components/ui/table";
import { EmptyState } from "@/components/empty-state";
import { TableSkeleton } from "@/components/skeletons";
import { Pagination } from "@/components/pagination";
import { __ } from "@wordpress/i18n";

export type Column<T> = {
  id: string;
  header: string;
  cell: (row: T) => React.ReactNode;
  sortValue?: (row: T) => string | number;
};

export function DataTable<T extends { id: string }>({
  rows,
  columns,
  loading,
  pageSize = 5,
  filterKeys,
}: {
  rows: T[];
  columns: Column<T>[];
  loading?: boolean;
  pageSize?: number;
  filterKeys?: Array<(row: T) => string>;
}) {
  const [query, setQuery] = useState("");
  const [sortId, setSortId] = useState<string | null>(null);
  const [sortDir, setSortDir] = useState<"asc" | "desc">("asc");
  const [page, setPage] = useState(1);

  const filtered = useMemo(() => {
    const q = query.trim().toLowerCase();
    let list = rows;
    if (q && filterKeys?.length) {
      list = list.filter((row) => filterKeys.some((fn) => fn(row).toLowerCase().includes(q)));
    }
    if (sortId) {
      const col = columns.find((c) => c.id === sortId);
      if (col?.sortValue) {
        list = [...list].sort((a, b) => {
          const av = col.sortValue!(a);
          const bv = col.sortValue!(b);
          if (av < bv) return sortDir === "asc" ? -1 : 1;
          if (av > bv) return sortDir === "asc" ? 1 : -1;
          return 0;
        });
      }
    }
    return list;
  }, [rows, query, filterKeys, sortId, sortDir, columns]);

  const pageCount = Math.max(1, Math.ceil(filtered.length / pageSize));
  const pageRows = filtered.slice((page - 1) * pageSize, page * pageSize);

  if (loading) return <TableSkeleton />;

  return (
    <div className="grid gap-3">
      <Input
        value={query}
        onChange={(e) => {
          setQuery(e.target.value);
          setPage(1);
        }}
        placeholder={__("Search…", "wpland-plugin-template")}
      />
      {filtered.length === 0 ? (
        <EmptyState title={__("No results", "wpland-plugin-template")} description={__("Try another search.", "wpland-plugin-template")} />
      ) : (
        <>
          <Table>
            <TableHeader>
              <TableRow>
                {columns.map((col) => (
                  <TableHead key={col.id}>
                    {col.sortValue ? (
                      <Button
                        type="button"
                        variant="ghost"
                        size="sm"
                        className="px-0"
                        onClick={() => {
                          if (sortId === col.id) setSortDir((d) => (d === "asc" ? "desc" : "asc"));
                          else {
                            setSortId(col.id);
                            setSortDir("asc");
                          }
                        }}
                      >
                        {col.header}
                      </Button>
                    ) : (
                      col.header
                    )}
                  </TableHead>
                ))}
              </TableRow>
            </TableHeader>
            <TableBody>
              {pageRows.map((row) => (
                <TableRow key={row.id}>
                  {columns.map((col) => (
                    <TableCell key={col.id}>{col.cell(row)}</TableCell>
                  ))}
                </TableRow>
              ))}
            </TableBody>
          </Table>
          <Pagination page={page} pageCount={pageCount} onPageChange={setPage} />
        </>
      )}
    </div>
  );
}
