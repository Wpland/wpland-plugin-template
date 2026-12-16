import { Button } from "@/components/ui/button";
import { __ } from "@wordpress/i18n";

export function Pagination({
  page,
  pageCount,
  onPageChange,
}: {
  page: number;
  pageCount: number;
  onPageChange: (page: number) => void;
}) {
  if (pageCount <= 1) return null;
  return (
    <div className="flex items-center justify-end gap-2">
      <Button type="button" variant="outline" size="sm" disabled={page <= 1} onClick={() => onPageChange(page - 1)}>
        {__("Previous", "wpland-plugin-template")}
      </Button>
      <span className="text-xs text-[var(--color-muted-foreground)]">
        {page} / {pageCount}
      </span>
      <Button type="button" variant="outline" size="sm" disabled={page >= pageCount} onClick={() => onPageChange(page + 1)}>
        {__("Next", "wpland-plugin-template")}
      </Button>
    </div>
  );
}
