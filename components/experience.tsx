"use client"

import { useEffect, useRef, useState } from "react"
import { Briefcase, Calendar } from "lucide-react"

const experiences = [
  {
    company: "OVERWATCH SERVICES S.A.S",
    role: "CTO · Co-Founder",
    period: "2024 - Actualidad",
    description:
      "Lidero la visión tecnológica y la arquitectura de Overwatch, alineando producto, negocio y tecnología desde etapas tempranas. Trabajo de forma hands-on en el desarrollo de soluciones web y mobile escalables, priorizando seguridad, mantenibilidad y calidad. Además, promuevo activamente la comunidad tech impulsando eventos, iniciativas y espacios que fortalecen el ecosistema tecnológico local.",
    achievements: [
      "Definición de stack y arquitectura tecnológica end-to-end",
      "Desarrollo de productos web y mobile listos para producción",
      "Implementación de buenas prácticas de desarrollo y seguridad",
      "Impulso y apoyo a eventos, comunidades y espacios tecnológicos"
    ],
    current: true
  },
  {
    company: "GSI GROUP S.A.S",
    role: "Ingeniero de Sistemas · Full Stack Developer",
    period: "2021 - Actualidad",
    description:
      "Desarrollo y mantengo sistemas críticos para la operación del sector oil & gas. Lideré el diseño y desarrollo completo de un sistema CMMS en producción, enfocado en la gestión de activos, mantenimientos, trazabilidad y control del historial técnico. Trabajo principalmente en backend construyendo soluciones robustas, escalables y alineadas a procesos reales de negocio.",
    achievements: [
      "Diseño y desarrollo completo de sistema CMMS en producción",
      "Arquitectura backend con Laravel, Node.js y bases de datos SQL",
      "Gestión de activos, órdenes de trabajo y trazabilidad operativa",
      "Evolución continua del sistema según necesidades del negocio"
    ],
    current: true
  },
  {
    company: "FORCAP / Alcaldía Distrital de Barrancabermeja",
    role: "Desarrollador Web",
    period: "2020",
    description:
      "Participé en el diseño y desarrollo de soluciones web institucionales, brindando apoyo tecnológico a programas sociales y procesos internos, trabajando de la mano con equipos y stakeholders gubernamentales.",
    achievements: [
      "Desarrollo de aplicaciones web institucionales",
      "Apoyo tecnológico a programas sociales del distrito",
      "Trabajo con equipos multidisciplinarios y entidades públicas"
    ],
    current: false
  },
  {
    company: "CAFABA",
    role: "Desarrollador de Software · Prácticas Profesionales",
    period: "2021",
    description:
      "Prácticas profesionales enfocadas en desarrollo y mantenimiento de aplicaciones web internas, soporte tecnológico y mejora de sistemas existentes dentro de la organización.",
    achievements: [
      "Rediseño y apoyo en el desarrollo del aplicativo web TUCAFI",
      "Soporte a plataformas internas y herramientas académicas",
      "Primer experiencia profesional en entornos de desarrollo reales"
    ],
    current: false
  }
];


export default function Experience() {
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
    <section id="experience" ref={sectionRef} className="py-24 bg-gradient-to-b from-background to-card/30">
      <div className="container mx-auto px-4">
        <div
          className={`max-w-4xl mx-auto transition-all duration-1000 ${
            isVisible ? "opacity-100 translate-y-0" : "opacity-0 translate-y-10"
          }`}
        >
          <h2 className="text-4xl md:text-5xl font-bold mb-4 text-center">
            <span className="text-primary font-mono">{"<"}</span>
            Experiencia
            <span className="text-accent font-mono">{" />"}</span>
          </h2>

          <div className="w-20 h-1 bg-gradient-to-r from-primary to-accent mx-auto mb-12" />

          <div className="relative">
            {/* Timeline line */}
            <div className="absolute left-0 md:left-1/2 top-0 bottom-0 w-0.5 bg-gradient-to-b from-primary via-accent to-primary" />

            <div className="space-y-8">
              {experiences.map((exp, idx) => (
                <div
                  key={exp.company}
                  className="relative pl-8 md:pl-0 md:ml-auto md:mr-auto md:w-[calc(100%-2rem)]"
                  style={{ animationDelay: `${idx * 200}ms` }}
                >
                  {/* Timeline dot */}
                  <div
                    className={`absolute top-6 left-0 md:left-auto md:-translate-x-[calc(50%+2rem)] w-4 h-4 rounded-full ${
                      exp.current ? "bg-primary neon-border" : "bg-accent"
                    } z-10`}
                  />

                  <div className={`glass p-6 rounded-lg hover:border-primary/50 transition-all w-full`}>
                    <div className="flex items-center gap-2 mb-2 flex-wrap">
                      <Briefcase className="w-5 h-5 text-primary" />
                      <h3 className="text-xl font-bold">{exp.company}</h3>
                      {exp.current && (
                        <span className="px-2 py-1 text-xs bg-primary/20 text-primary rounded border border-primary/50">
                          Actual
                        </span>
                      )}
                    </div>

                    <p className="text-lg font-semibold text-accent mb-2">{exp.role}</p>

                    <div className="flex items-center gap-2 text-muted-foreground mb-4">
                      <Calendar className="w-4 h-4" />
                      <span className="text-sm font-mono">{exp.period}</span>
                    </div>

                    <p className="text-muted-foreground mb-4 text-balance">{exp.description}</p>

                    <ul className="space-y-2">
                      {exp.achievements.map((achievement, i) => (
                        <li key={i} className="text-sm text-muted-foreground flex items-start gap-2">
                          <span className="text-primary mt-1">▹</span>
                          <span>{achievement}</span>
                        </li>
                      ))}
                    </ul>
                  </div>
                </div>
              ))}
            </div>
          </div>
        </div>
      </div>
    </section>
  )
}
