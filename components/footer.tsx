export default function Footer() {
  return (
    <footer className="py-12 border-t border-border bg-card/30">
      <div className="container mx-auto px-4">
        <div className="text-center">
          <p className="text-lg font-mono mb-4">
            <span className="text-primary">{"{"}</span>
            <span className="text-muted-foreground mx-2">Built with code, caffeine and neon dreams.</span>
            <span className="text-accent">{"}"}</span>
          </p>

          <p className="text-sm text-muted-foreground">
            © {new Date().getFullYear()} Joan Sebastian Giraldo Morales. Todos los derechos reservados.
          </p>

          <p className="text-xs text-muted-foreground mt-4 font-mono">
            <span className="text-primary">sgiraldomor.com</span> | Hecho con{" "}
            <span className="text-accent">Next.js</span> y <span className="text-primary">Tailwind CSS</span>
          </p>
        </div>
      </div>
    </footer>
  )
}
