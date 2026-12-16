import { cn } from "@/lib/utils";

export function EmptyState({ title, description, className, action }: { title: string; description?: string; className?: string; action?: React.ReactNode }) {
  return (
    <div className={cn("flex flex-col items-center justify-center gap-2 rounded-[var(--radius-surface)] border border-dashed border-[var(--color-border)] px-6 py-10 text-center", className)}>
      <p className="text-sm font-medium">{title}</p>
      {description ? <p className="text-sm text-[var(--color-muted-foreground)]">{description}</p> : null}
      {action}
    </div>
  );
}
