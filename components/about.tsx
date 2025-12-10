"use client"

import { useEffect, useRef, useState } from "react"
import { Code2, Shield, Terminal } from "lucide-react"

export default function About() {
  const [isVisible, setIsVisible] = useState(false)
  const sectionRef = useRef<HTMLElement>(null)

  useEffect(() => {
    const observer = new IntersectionObserver(
      ([entry]) => {
        if (entry.isIntersecting) {
          setIsVisible(true)
        }
      },
      { threshold: 0.1 },
    )

    if (sectionRef.current) {
      observer.observe(sectionRef.current)
    }

    return () => observer.disconnect()
  }, [])

  return (
    <section id="about" ref={sectionRef} className="py-24 bg-gradient-to-b from-background to-card/30">
      <div className="container mx-auto px-4">
        <div
          className={`max-w-4xl mx-auto transition-all duration-1000 ${
            isVisible ? "opacity-100 translate-y-0" : "opacity-0 translate-y-10"
          }`}
        >
          <h2 className="text-4xl md:text-5xl font-bold mb-4 text-center">
            <span className="text-primary font-mono">{"<"}</span>
            Sobre mí
            <span className="text-accent font-mono">{" />"}</span>
          </h2>

          <div className="w-20 h-1 bg-gradient-to-r from-primary to-accent mx-auto mb-12" />

          <div className="space-y-6 text-lg leading-relaxed">
            <p className="text-muted-foreground text-balance">
              Soy un <span className="text-primary font-semibold">Ingeniero de Sistemas</span> apasionado por crear
              soluciones tecnológicas que resuelven problemas reales. Con más de{" "}
              <span className="text-accent font-semibold">4 años de experiencia</span>, he desarrollado sistemas
              complejos en producción que gestionan operaciones críticas de negocio.
            </p>

            <p className="text-muted-foreground text-balance">
              Mi enfoque está en construir arquitecturas robustas y escalables, desde el backend hasta interfaces de
              usuario intuitivas. He liderado el desarrollo de un{" "}
              <span className="text-primary font-semibold">sistema CMMS completo</span> para gestión de activos y
              mantenimiento, manejando miles de registros y operaciones diarias.
            </p>

            <p className="text-muted-foreground text-balance">
              Más allá del código, me fascina la <span className="text-accent font-semibold">ciberseguridad</span> y la
              arquitectura de sistemas. Creo que el mejor código no solo funciona, sino que es seguro, mantenible y
              preparado para escalar.
            </p>
          </div>

          {/* Feature cards */}
          <div className="grid md:grid-cols-3 gap-6 mt-12">
            <div className="glass p-6 rounded-lg hover:border-primary transition-all group">
              <Code2 className="w-10 h-10 text-primary mb-4 group-hover:scale-110 transition-transform" />
              <h3 className="font-semibold text-lg mb-2">Desarrollo Full Stack</h3>
              <p className="text-sm text-muted-foreground">
                De la base de datos a la interfaz, construyendo experiencias completas
              </p>
            </div>

            <div className="glass p-6 rounded-lg hover:border-accent transition-all group">
              <Terminal className="w-10 h-10 text-accent mb-4 group-hover:scale-110 transition-transform" />
              <h3 className="font-semibold text-lg mb-2">Arquitectura de Sistemas</h3>
              <p className="text-sm text-muted-foreground">
                Diseñando soluciones escalables y mantenibles para producción
              </p>
            </div>

            <div className="glass p-6 rounded-lg hover:border-primary transition-all group">
              <Shield className="w-10 h-10 text-primary mb-4 group-hover:scale-110 transition-transform" />
              <h3 className="font-semibold text-lg mb-2">Seguridad</h3>
              <p className="text-sm text-muted-foreground">
                Código robusto con enfoque en ciberseguridad y mejores prácticas
              </p>
            </div>
          </div>
        </div>
      </div>
    </section>
  )
}
