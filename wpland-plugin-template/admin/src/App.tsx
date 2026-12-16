import { useEffect, useState } from "react";
import { __ } from "@wordpress/i18n";
import { toast } from "sonner";
import { Alert, AlertDescription, AlertTitle } from "@/components/ui/alert";
import {
  AlertDialog,
  AlertDialogAction,
  AlertDialogCancel,
  AlertDialogContent,
  AlertDialogDescription,
  AlertDialogFooter,
  AlertDialogHeader,
  AlertDialogTitle,
} from "@/components/ui/alert-dialog";
import { Button } from "@/components/ui/button";
import { Card, CardContent, CardHeader, CardTitle } from "@/components/ui/card";
import { Checkbox } from "@/components/ui/checkbox";
import { Dialog, DialogContent, DialogDescription, DialogHeader, DialogTitle, DialogTrigger } from "@/components/ui/dialog";
import { Input } from "@/components/ui/input";
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from "@/components/ui/select";
import { Switch } from "@/components/ui/switch";
import { Tabs, TabsContent, TabsList, TabsTrigger } from "@/components/ui/tabs";
import { Textarea } from "@/components/ui/textarea";
import { Toaster } from "@/components/ui/sonner";
import { AmountInput } from "@/components/amount-input";
import { DataTable, type Column } from "@/components/data-table";
import { DatePicker } from "@/components/date-picker";
import { EmptyState } from "@/components/empty-state";
import { Field } from "@/components/field";
import { PhoneInput } from "@/components/phone-input";
import { FormSkeleton, TableSkeleton } from "@/components/skeletons";
import { LoadProvider, useLoadTask, useNavigationProgress } from "./load";
import { loadSchema, saveSettings } from "./api";
import { formatNumber } from "@/lib/format";
import type { AdminConfig, SchemaField, SettingsSchema } from "./types";

interface Row {
  id: string;
  title: string;
  amount: number;
  status: string;
}

const SAMPLE_ROWS: Row[] = [
  { id: "1", title: __("Sample note", "wpland-plugin-template"), amount: 1250000, status: __("Active", "wpland-plugin-template") },
  { id: "2", title: __("Test order", "wpland-plugin-template"), amount: 890000, status: __("Closed", "wpland-plugin-template") },
];

const SCREENS = [
  { id: "settings", label: __("Settings", "wpland-plugin-template") },
  { id: "table", label: __("List", "wpland-plugin-template") },
  { id: "fields", label: __("Sample fields", "wpland-plugin-template") },
] as const;

function portalRoot(): HTMLElement | null {
  return document.getElementById("wpland-pt-admin");
}

export function App({ config }: { config: AdminConfig }) {
  return (
    <LoadProvider>
      <Toaster position="bottom-left" />
      <Screen config={config} />
    </LoadProvider>
  );
}

function Screen({ config }: { config: AdminConfig }) {
  const startTask = useLoadTask();
  const [schema, setSchema] = useState<SettingsSchema | null>(null);
  const [values, setValues] = useState<Record<string, unknown>>({});
  const [error, setError] = useState("");
  const [loading, setLoading] = useState(true);
  const [saving, setSaving] = useState(false);
  const [confirmOpen, setConfirmOpen] = useState(false);
  const [rows, setRows] = useState(SAMPLE_ROWS);
  const [screen, setScreen] = useState<(typeof SCREENS)[number]["id"]>("settings");
  const [section, setSection] = useState("general");
  const [mode, setMode] = useState("live");
  useNavigationProgress(screen + ":" + section);

  useEffect(() => {
    let active = true;
    const finish = startTask();
    loadSchema(config)
      .then((next) => {
        if (!active) return;
        setSchema(next);
        const initial: Record<string, unknown> = {};
        next.fields.forEach((field) => {
          initial[field.name] = field.default;
        });
        setValues(initial);
      })
      .catch((reason: unknown) => {
        if (active) setError(reason instanceof Error ? reason.message : __("The settings could not be read.", "wpland-plugin-template"));
      })
      .finally(() => {
        if (active) setLoading(false);
        finish();
      });
    return () => {
      active = false;
      finish();
    };
  }, [config, startTask]);

  async function onSave() {
    if (!schema) return;
    setSaving(true);
    setError("");
    try {
      const message = await saveSettings(config, schema.submit.endpoint, values);
      toast.success(message);
    } catch (reason: unknown) {
      const message = reason instanceof Error ? reason.message : __("Save failed.", "wpland-plugin-template");
      setError(message);
      toast.error(message);
    } finally {
      setSaving(false);
    }
  }

  const general = schema?.fields.filter((field) => field.type === "switch" || field.name === "site_url") ?? [];
  const copy = schema?.fields.filter((field) => field.type !== "switch" && field.name !== "site_url") ?? [];

  const columns: Column<Row>[] = [
    { id: "title", header: __("Title", "wpland-plugin-template"), cell: (r) => r.title, sortValue: (r) => r.title },
    { id: "amount", header: __("Amount", "wpland-plugin-template"), cell: (r) => formatNumber(r.amount), sortValue: (r) => r.amount },
    { id: "status", header: __("Status", "wpland-plugin-template"), cell: (r) => r.status, sortValue: (r) => r.status },
  ];

  return (
    <div className="space-y-4">
      {error ? (
        <Alert variant="destructive">
          <AlertTitle>{__("Error", "wpland-plugin-template")}</AlertTitle>
          <AlertDescription>{error}</AlertDescription>
        </Alert>
      ) : null}

      <Tabs value={screen} onValueChange={(value) => setScreen(value as (typeof SCREENS)[number]["id"])}>
        <header className="mb-4 space-y-3">
          <div>
            <p className="text-xs font-semibold text-[var(--color-brand)]">WPLand</p>
            <h1 className="text-2xl font-bold">{schema?.title ?? __("WPLand Plugin Template", "wpland-plugin-template")}</h1>
          </div>
          <TabsList aria-label={__("Plugin sections", "wpland-plugin-template")} className="w-full justify-start">
            {SCREENS.map((item) => (
              <TabsTrigger key={item.id} value={item.id}>
                {item.label}
              </TabsTrigger>
            ))}
          </TabsList>
        </header>

        <TabsContent value="settings">
          {loading ? <FormSkeleton /> : null}
          {!loading && schema && schema.fields.length === 0 ? (
            <EmptyState title={__("No fields", "wpland-plugin-template")} description={__("The settings schema is empty.", "wpland-plugin-template")} />
          ) : null}
          {!loading && schema && schema.fields.length > 0 ? (
            <Tabs value={section} onValueChange={setSection}>
              <TabsList aria-label={__("Settings sections", "wpland-plugin-template")}>
                <TabsTrigger value="general">{__("General", "wpland-plugin-template")}</TabsTrigger>
                <TabsTrigger value="copy">{__("Text", "wpland-plugin-template")}</TabsTrigger>
              </TabsList>
              <TabsContent value="general">
                <Card>
                  <CardHeader>
                    <CardTitle>{__("General", "wpland-plugin-template")}</CardTitle>
                  </CardHeader>
                  <CardContent className="space-y-4">
                    {general.map((field) => (
                      <FieldControl key={field.name} field={field} value={values[field.name]} onChange={(value) => setValues((c) => ({ ...c, [field.name]: value }))} />
                    ))}
                    <Field label={__("Mode", "wpland-plugin-template")} htmlFor="sample-mode">
                      <Select value={mode} onValueChange={setMode}>
                        <SelectTrigger id="sample-mode">
                          <SelectValue />
                        </SelectTrigger>
                        <SelectContent container={portalRoot()}>
                          <SelectItem value="live">{__("Live", "wpland-plugin-template")}</SelectItem>
                          <SelectItem value="test">{__("Test", "wpland-plugin-template")}</SelectItem>
                        </SelectContent>
                      </Select>
                    </Field>
                    <FormActions schema={schema} saving={saving} onSave={() => void onSave()} onClear={() => setConfirmOpen(true)} />
                  </CardContent>
                </Card>
              </TabsContent>
              <TabsContent value="copy">
                <Card>
                  <CardHeader>
                    <CardTitle>{__("Text", "wpland-plugin-template")}</CardTitle>
                  </CardHeader>
                  <CardContent className="space-y-4">
                    {copy.map((field) => (
                      <FieldControl key={field.name} field={field} value={values[field.name]} onChange={(value) => setValues((c) => ({ ...c, [field.name]: value }))} />
                    ))}
                    <FormActions schema={schema} saving={saving} onSave={() => void onSave()} onClear={() => setConfirmOpen(true)} />
                  </CardContent>
                </Card>
              </TabsContent>
            </Tabs>
          ) : null}
        </TabsContent>

        <TabsContent value="table">
          {loading ? <TableSkeleton /> : <DataTable rows={rows} columns={columns} filterKeys={[(r) => r.title, (r) => r.status]} />}
        </TabsContent>

        <TabsContent value="fields">
          {loading ? <FormSkeleton /> : <SampleFields currency={config.currency} />}
        </TabsContent>
      </Tabs>

      <AlertDialog open={confirmOpen} onOpenChange={setConfirmOpen}>
        <AlertDialogContent container={portalRoot()}>
          <AlertDialogHeader>
            <AlertDialogTitle>{__("Clear the note?", "wpland-plugin-template")}</AlertDialogTitle>
            <AlertDialogDescription>{__("Only this form's note is cleared.", "wpland-plugin-template")}</AlertDialogDescription>
          </AlertDialogHeader>
          <AlertDialogFooter>
            <AlertDialogCancel>{__("Cancel", "wpland-plugin-template")}</AlertDialogCancel>
            <AlertDialogAction
              onClick={() => {
                setValues((current) => ({ ...current, notice: "" }));
                setRows([]);
                toast.message(__("The note was cleared.", "wpland-plugin-template"));
              }}
            >
              {__("Clear", "wpland-plugin-template")}
            </AlertDialogAction>
          </AlertDialogFooter>
        </AlertDialogContent>
      </AlertDialog>
    </div>
  );
}

function FormActions({
  schema,
  saving,
  onSave,
  onClear,
}: {
  schema: SettingsSchema;
  saving: boolean;
  onSave: () => void;
  onClear: () => void;
}) {
  return (
    <div className="flex gap-2">
      <Button disabled={saving} onClick={onSave} className={saving ? "wpland-progress" : undefined}>
        {saving ? <span className="wpland-pt-spin inline-block h-4 w-4 rounded-full border-2 border-white border-t-transparent" /> : null}
        {schema.submit.label}
      </Button>
      <Button variant="outline" onClick={onClear}>
        {__("Clear note", "wpland-plugin-template")}
      </Button>
      <Dialog>
        <DialogTrigger asChild>
          <Button variant="secondary">{__("About", "wpland-plugin-template")}</Button>
        </DialogTrigger>
        <DialogContent container={portalRoot()}>
          <DialogHeader>
            <DialogTitle>{__("WPLand Plugin Template", "wpland-plugin-template")}</DialogTitle>
            <DialogDescription>{__("Starter settings screen built with shadcn/ui.", "wpland-plugin-template")}</DialogDescription>
          </DialogHeader>
        </DialogContent>
      </Dialog>
    </div>
  );
}

function FieldControl({
  field,
  value,
  onChange,
}: {
  field: SchemaField;
  value: unknown;
  onChange: (value: unknown) => void;
}) {
  const ltr = field.direction === "ltr";
  if (field.type === "switch") {
    const on = value === 1 || value === true || value === "1";
    return (
      <div className="flex w-fit items-center gap-3">
        <div className="min-w-0 space-y-1">
          <p className="text-sm font-medium">{field.label}</p>
          {field.description ? <p className="text-xs text-[var(--color-muted-foreground)]">{field.description}</p> : null}
        </div>
        <Switch
          checked={on}
          onCheckedChange={(checked) => onChange(checked ? 1 : 0)}
          aria-label={field.label}
        />
      </div>
    );
  }
  if (field.type === "textarea") {
    return (
      <Field label={field.label} htmlFor={field.name} hint={field.description}>
        <Textarea
          id={field.name}
          rows={field.rows ?? 3}
          value={typeof value === "string" ? value : ""}
          placeholder={field.placeholder}
          onChange={(event) => onChange(event.target.value)}
        />
      </Field>
    );
  }
  return (
    <Field label={field.label} htmlFor={field.name} hint={field.description}>
      <Input
        id={field.name}
        className={ltr ? "wpland-ltr" : undefined}
        dir={ltr ? "ltr" : undefined}
        value={typeof value === "string" ? value : ""}
        placeholder={field.placeholder}
        onChange={(event) => onChange(event.target.value)}
      />
    </Field>
  );
}

function SampleFields({ currency }: { currency?: string }) {
  const [date, setDate] = useState<Date | null>(null);
  const [mobile, setMobile] = useState("");
  const [mobileValid, setMobileValid] = useState(false);
  const [amount, setAmount] = useState<number | null>(null);
  const [emailOn, setEmailOn] = useState(true);
  const [smsOn, setSmsOn] = useState(false);

  return (
    <Card>
      <CardHeader>
        <CardTitle>{__("Ready-made fields", "wpland-plugin-template")}</CardTitle>
      </CardHeader>
      <CardContent className="grid gap-4 md:grid-cols-2">
        <Field label={__("Date", "wpland-plugin-template")}>
          <DatePicker value={date} onChange={setDate} clearable />
        </Field>
        <Field label={__("Amount", "wpland-plugin-template")}>
          <AmountInput value={amount} onChange={setAmount} currency={currency} />
        </Field>
        <Field
          label={__("Phone", "wpland-plugin-template")}
          error={mobile && !mobileValid ? __("The phone number is not valid.", "wpland-plugin-template") : undefined}
        >
          <PhoneInput
            value={mobile}
            onChange={(value, valid) => {
              setMobile(value);
              setMobileValid(valid);
            }}
          />
        </Field>
        <Field label={__("Notices", "wpland-plugin-template")}>
          <div className="flex flex-col gap-3">
            <label className="flex items-center gap-2 text-sm">
              <Checkbox checked={emailOn} onCheckedChange={(v) => setEmailOn(v === true)} />
              {__("Email", "wpland-plugin-template")}
            </label>
            <label className="flex items-center gap-2 text-sm">
              <Checkbox checked={smsOn} onCheckedChange={(v) => setSmsOn(v === true)} />
              {__("SMS", "wpland-plugin-template")}
            </label>
          </div>
        </Field>
      </CardContent>
    </Card>
  );
}
