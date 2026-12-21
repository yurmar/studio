import { useEffect, useRef, useState } from 'react'
import { motion, useInView } from 'framer-motion'
import { ArrowRight } from 'lucide-react'
import { Link, useNavigate } from 'react-router-dom'
import { apiGetProjects, ProjectItem } from '@/api/projects'
import ExampleCard from '@/components/ui/ExampleCard'

/** Блок на главной: тот же вид, что у «Интерактивных демо». Редактирование работ — на /portfolio. */
export default function PortfolioSection() {
    const ref      = useRef(null)
    const isInView = useInView(ref, { once: true, amount: 0.2 })
    const navigate = useNavigate()
    const [items, setItems] = useState<ProjectItem[]>([])

    useEffect(() => {
        apiGetProjects().then(r => setItems(r.data)).catch(() => {})
    }, [])

    const visible = items.filter(p => p.is_active).slice(0, 3)

    const openProject = (url: string | null) => {
        if (url) window.open(url, '_blank', 'noopener,noreferrer')
        else navigate('/portfolio')
    }

    return (
        <section id="portfolio" ref={ref} className="py-24 px-4">
            <div className="max-w-6xl mx-auto">
                <motion.div
                    initial={{ opacity: 0, y: 30 }}
                    animate={isInView ? { opacity: 1, y: 0 } : {}}
                    transition={{ duration: 0.6 }}
                    className="mb-12"
                >
                    <p className="text-sky-400 text-sm font-medium tracking-widest uppercase mb-2">Портфолио</p>
                    <h2 className="text-4xl md:text-5xl font-bold">Несколько недавних работ</h2>
                </motion.div>

                {visible.length === 0 ? (
                    <motion.p
                        initial={{ opacity: 0 }}
                        animate={isInView ? { opacity: 1 } : {}}
                        className="text-muted-foreground text-center py-16"
                    >
                        Работы скоро появятся
                    </motion.p>
                ) : (
                    <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                        {visible.map((item, i) => (
                            <ExampleCard
                                key={item.id}
                                folder={{
                                    id:              item.id,
                                    name:            item.title,
                                    // Вымышленные работы должны быть помечены и здесь.
                                    description:     item.is_concept ? 'Концепт, не для реальных заказчиков' : item.stack,
                                    icon:            null,
                                    color:           null,
                                    screenshot_path: item.screenshot_path,
                                    url:             item.url ? new URL(item.url, window.location.origin).href : null,
                                    is_active:       item.is_active,
                                    sort_order:      item.sort_order,
                                }}
                                index={i}
                                isAuth={false}
                                isInView={isInView}
                                onClick={f => openProject(f.url)}
                                onEdit={() => {}}
                                onDelete={() => {}}
                            />
                        ))}
                    </div>
                )}

                {items.length > 0 && (
                    <motion.div
                        initial={{ opacity: 0 }}
                        animate={isInView ? { opacity: 1 } : {}}
                        transition={{ delay: 0.5 }}
                        className="mt-10 text-center"
                    >
                        <Link
                            to="/portfolio"
                            className="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-medium text-sky-400 hover:text-sky-300 border border-sky-500/20 hover:border-sky-500/40 hover:bg-sky-500/5 transition-all"
                        >
                            Все работы <ArrowRight size={15} />
                        </Link>
                    </motion.div>
                )}
            </div>
        </section>
    )
}
