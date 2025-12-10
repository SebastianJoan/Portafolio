"use client"

import { useEffect, useRef, useState } from "react"
import { ExternalLink, Github } from "lucide-react"
import { Button } from "@/components/ui/button"

import gema_bg from "../public/assets/proyectos/gematech.png";
import ovgamejam_bg from "../public/assets/proyectos/ovgamejam.png";
import labruja_bg from "../public/assets/proyectos/labrujademiex.png";
import ov_bg from "../public/assets/proyectos/overwatch.png";
import vecto_bg from "../public/assets/proyectos/vecto.webp";
import event_bg from "../public/assets/proyectos/event_plus_home.webp";
import cristal_bg from "../public/assets/proyectos/crystal.webp";
import gworks_bg from "../public/assets/proyectos/gworks.png";
import testik_bg from "../public/assets/proyectos/testik.png";
import gsi_bg from "../public/assets/proyectos/groupgsi.png";

import Image from "next/image";

const projects = [
  {
    title: "Overwatch Services",
    description:
      "Sitio web corporativo de Overwatch Services, diseñado para presentar servicios tecnológicos, visión de la empresa y capacidades técnicas. Desarrollo moderno con enfoque en rendimiento, escalabilidad, accesibilidad y posicionamiento SEO.",
    tags: ["Laravel", "React", "Tailwind CSS", "Web Corporativa"],
    image: ov_bg,
    featured: true,
  },
  {
    title: "GEMA | Gestión de Mantenimiento Autónomo",
    description:
      "Sistema empresarial de gestión de mantenimiento y activos desarrollado para operación en entornos reales. Permite la gestión de órdenes de trabajo, trazabilidad completa, historial técnico y control operativo. Backend robusto construido con Laravel y bases de datos MySQL, con frontend moderno orientado a usabilidad y rendimiento.",
    tags: ["Laravel", "PHP", "MySQL", "React", "CMMS"],
    image: gema_bg,
    featured: false,
  },
  {
    title: "OV Game Jam",
    description:
      "Plataforma web y landing oficial de un evento tecnológico enfocado en desarrollo de videojuegos y comunidad tech. Diseñada para promoción del evento, registro de participantes y fortalecimiento del ecosistema creativo y tecnológico.",
    tags: ["Next.js", "React", "Web", "Comunidades Tech"],
    image: ovgamejam_bg,
    featured: false,
  },
  {
    title: "La Bruja de Mi Ex",
    description:
      "Sitio web comercial desarrollado para una marca independiente, enfocado en presencia digital, visibilidad de productos y experiencia de usuario clara. Diseño responsive, optimización SEO y estructura pensada para conversión.",
    tags: ["Frontend", "UX/UI", "SEO", "Web Comercial", "Libro"],
    image: labruja_bg,
    featured: false,
  },
  {
    title: "Vecto",
    description:
      "Plataforma web desarrollada para la gestión y presentación de soluciones tecnológicas, enfocada en rendimiento, experiencia de usuario y estructura escalable. Arquitectura backend sólida con Laravel y frontend moderno para una interacción fluida y mantenible.",
    tags: ["Laravel", "React", "Tailwind CSS", "Web Platform"],
    image: vecto_bg,
    featured: false,
  },
  {
    title: "Crystal3D",
    description:
      "Sitio web orientado a la presentación de servicios y soluciones tecnológicas con énfasis en diseño moderno y claridad visual. Implementación enfocada en performance, responsive design y una experiencia de usuario limpia y profesional.",
    tags: ["Laravel", "React", "UI/UX", "Web Corporativa"],
    image: cristal_bg,
    featured: false,
  },
  {
    title: "Event[+]",
    description:
      "Plataforma web diseñada para la gestión y promoción de eventos tecnológicos y comunitarios. Enfocada en usabilidad, escalabilidad y facilidad de actualización de contenidos, permitiendo una comunicación efectiva con audiencias técnicas y no técnicas.",
    tags: ["Laravel", "React", "Eventos", "Comunidades Tech"],
    image: event_bg,
    featured: false,
  },
  {
    title: "GSI GROUP",
    description:
      "Plataforma web corporativa desarrollada para apoyar procesos internos y presencia digital de la empresa. Enfocada en estabilidad, seguridad y facilidad de mantenimiento, permitiendo la gestión de información clave y soporte a operaciones técnicas.",
    tags: ["Laravel", "PHP", "Web Corporativa", "Backend"],
    image: gsi_bg,
    featured: false,
  },
  {
    title: "Gworks",
    description:
      "Aplicación web orientada a la gestión de trabajos, tareas y procesos operativos. Diseñada para optimizar flujos internos, mejorar la trazabilidad de actividades y facilitar el seguimiento del trabajo en tiempo real.",
    tags: ["Laravel", "React", "Gestión", "Productividad"],
    image: gworks_bg,
    featured: false,
  },
  {
    title: "Testik",
    description:
      "Plataforma web enfocada en la recolección y visualización de información, diseñada para centralizar datos y facilitar la toma de decisiones. Implementación pensada para escalabilidad, claridad de información y uso eficiente por distintos perfiles de usuario.",
    tags: ["Laravel", "React", "Data", "Web Platform"],
    image: testik_bg,
    featured: false,
  } 
];


export default function Projects() {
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
    <section id="projects" ref={sectionRef} className="py-24 bg-background">
      <div className="container mx-auto px-4">
        <div
          className={`max-w-6xl mx-auto transition-all duration-1000 ${
            isVisible ? "opacity-100 translate-y-0" : "opacity-0 translate-y-10"
          }`}
        >
          <h2 className="text-4xl md:text-5xl font-bold mb-4 text-center">
            <span className="text-primary font-mono">{"<"}</span>
            Proyectos
            <span className="text-accent font-mono">{" />"}</span>
          </h2>

          <div className="w-20 h-1 bg-gradient-to-r from-primary to-accent mx-auto mb-12" />

          <div className="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            {projects.map((project, idx) => (
              <div
                key={project.title}
                className={`group glass rounded-lg overflow-hidden hover:border-primary/50 transition-all hover:scale-105 ${
                  project.featured ? "md:col-span-2 lg:col-span-2" : ""
                }`}
                style={{ animationDelay: `${idx * 100}ms` }}
              >
                <div className="relative overflow-hidden aspect-video">
                  <Image
                    src={project.image}
                    alt={project.title}
                    width={project.image.width}
                    height={project.image.height}
                    className="w-full h-full object-cover transition-transform group-hover:scale-110"
                  />
                  <div className="absolute inset-0 bg-gradient-to-t from-background via-background/50 to-transparent opacity-60" />
                </div>

                <div className="p-6">
                  <h3 className="text-xl font-bold mb-2 group-hover:text-primary transition-colors">{project.title}</h3>

                  <p className="text-muted-foreground mb-4 text-sm leading-relaxed">{project.description}</p>

                  <div className="flex flex-wrap gap-2 mb-4">
                    {project.tags.map((tag) => (
                      <span
                        key={tag}
                        className="px-3 py-1 text-xs font-mono bg-primary/10 text-primary border border-primary/30 rounded"
                      >
                        {tag}
                      </span>
                    ))}
                  </div>

                  <div className="flex gap-2">
                    <Button
                      size="sm"
                      variant="outline"
                      className="border-primary/50 text-primary hover:bg-primary hover:text-primary-foreground bg-transparent"
                    >
                      <ExternalLink className="w-4 h-4 mr-2" />
                      Ver más
                    </Button>
                    <Button size="sm" variant="ghost" className="text-muted-foreground hover:text-primary">
                      <Github className="w-4 h-4" />
                    </Button>
                  </div>
                </div>
              </div>
            ))}
          </div>
        </div>
      </div>
    </section>
  )
}
